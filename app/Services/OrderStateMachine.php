<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Guards order status transitions and runs their side effects
 * (refunds, portion release, notifications, courier auto-assignment, loyalty points).
 */
class OrderStateMachine
{
    public function __construct(private PaymentService $payments, private PointsService $points) {}

    public function can(?User $actor, Order $order, OrderStatus $to): bool
    {
        if (! $actor) {
            return false;
        }

        if (! $order->statusEnum()->canTransitionTo($to)) {
            return false;
        }

        if ($actor->isAdmin()) {
            return true;
        }

        $isOwner = (int) $order->user_id === (int) $actor->id;
        $isCook = (int) $order->cook?->user_id === (int) $actor->id;
        $isCourier = $order->courier_id && (int) $order->courier_id === (int) $actor->id;
        $status = $order->status;

        return match ($to) {
            OrderStatus::Cancelled => ($isOwner && in_array($status, ['pending', 'accepted']))
                || ($isCook && in_array($status, ['accepted', 'preparing'])),
            OrderStatus::Completed => ($isOwner && $status === 'delivered')
                || ($isCook && $status === 'ready' && $order->isPickup()),
            OrderStatus::Rejected => $isCook && $status === 'pending',
            OrderStatus::Accepted => $isCook && $status === 'pending',
            OrderStatus::Preparing => $isCook && $status === 'accepted',
            OrderStatus::Ready => $isCook && in_array($status, ['accepted', 'preparing']),
            OrderStatus::OnTheWay => $isCourier && $status === 'ready',
            OrderStatus::Delivered => $isCourier && $status === 'on_the_way',
            default => false,
        };
    }

    /**
     * @throws AuthorizationException when the actor may not perform the transition
     * @throws ValidationException when the transition itself is not valid
     */
    public function transition(Order $order, OrderStatus $to, ?User $actor, ?string $note = null, string $by = 'user'): Order
    {
        if ($actor && ! $this->can($actor, $order, $to)) {
            throw new AuthorizationException('شما مجاز به انجام این عملیات نیستید.');
        }

        if (! $order->statusEnum()->canTransitionTo($to)) {
            throw ValidationException::withMessages(['status' => 'تغییر وضعیت سفارش از «'.$order->statusLabel().'» به «'.$to->label().'» امکان‌پذیر نیست.']);
        }

        return DB::transaction(function () use ($order, $to, $note, $by) {
            /** @var Order $order */
            $order = Order::query()->lockForUpdate()->find($order->id);
            $from = $order->statusEnum();
            $customer = $order->user;
            $cookUser = $order->cook?->user;

            $order->status = $to->value;
            $order->appendHistory($to->value, $by, $note);

            switch ($to) {
                case OrderStatus::Accepted:
                    $order->accepted_at = now();
                    Notifier::send($customer, 'سفارش تأیید شد', "آشپزخانهٔ {$order->cook?->kitchen_name} سفارش {$order->number} را تأیید کرد.", $order->url(), 'check-circle');
                    break;

                case OrderStatus::Preparing:
                    Notifier::send($customer, 'آماده‌سازی آغاز شد', "سفارش {$order->number} در حال آماده‌سازی است.", $order->url(), 'fire');
                    break;

                case OrderStatus::Ready:
                    $order->ready_marked_at = now();
                    Notifier::send($customer, 'سفارش آماده است', $order->isPickup()
                        ? "سفارش {$order->number} آماده است؛ می‌توانید آن را تحویل بگیرید."
                        : "سفارش {$order->number} آماده است و به‌زودی تحویل پیک می‌شود.", $order->url(), 'bell-alert');

                    if (! $order->isPickup()) {
                        if ($order->courier) {
                            Notifier::send($order->courier, 'غذا آمادهٔ تحویل است', "سفارش {$order->number} را می‌توانید از آشپزخانه تحویل بگیرید.", route('courier.orders.show', $order), 'truck');
                        } elseif (Settings::bool('auto_assign_courier', false)) {
                            // resolved lazily: OrderService depends on this class, so it cannot be injected in the constructor
                            app(OrderService::class)->autoAssignCourier($order);
                        }
                    }
                    break;

                case OrderStatus::OnTheWay:
                    Notifier::send($customer, 'پیک در مسیر است', "سفارش {$order->number} توسط پیک تحویل گرفته شد.", $order->url(), 'truck');
                    break;

                case OrderStatus::Delivered:
                    $order->delivered_at = now();
                    $order->cash_collected = $order->payment_method === 'cash';
                    $order->courier?->courierProfile?->increment('deliveries_count');
                    Notifier::send($customer, 'سفارش تحویل شد', "سفارش {$order->number} تحویل شد. لطفاً دریافت را تأیید و نظر خود را ثبت کنید.", $order->url(), 'check-circle');
                    Notifier::send($cookUser, 'سفارش تحویل شد', "سفارش {$order->number} به مشتری تحویل داده شد.", route('cook.orders.show', $order), 'check-circle');
                    break;

                case OrderStatus::Completed:
                    $order->completed_at ??= now();
                    $points = $this->points->award($order);
                    Notifier::send($customer, 'سفارش تکمیل شد', "سفارش {$order->number} با موفقیت تکمیل شد.".($points ? ' '.fa_num($points).' امتیاز وفاداری گرفتید.' : ''), $order->url(), 'star');
                    Notifier::send($cookUser, 'سفارش تکمیل شد', "سفارش {$order->number} تکمیل شد و به مانده تسویه اضافه گردید.", route('cook.payouts.index'), 'banknotes');
                    break;

                case OrderStatus::Rejected:
                case OrderStatus::Cancelled:
                    $order->cancelled_at = now();
                    $order->cancelled_by = $by;
                    $order->cancel_reason = $note ?: ($to === OrderStatus::Rejected ? 'رد شده توسط آشپز' : 'لغو شد');
                    $this->releasePortions($order);
                    $this->payments->refundOrder($order, $order->cancel_reason);
                    Notifier::send($customer, $to === OrderStatus::Rejected ? 'سفارش رد شد' : 'سفارش لغو شد',
                        "سفارش {$order->number} لغو شد. دلیل: {$order->cancel_reason}".($order->payment_status === 'refunded' ? ' مبلغ پرداخت‌شده به کیف پول شما بازگردانده شد.' : ''),
                        $order->url(), 'x-mark');
                    if ($by === 'user' && $cookUser) {
                        Notifier::send($cookUser, 'لغو سفارش توسط مشتری', "مشتری سفارش {$order->number} را لغو کرد.", route('cook.orders.show', $order), 'x-mark');
                    }
                    if ($order->courier) {
                        Notifier::send($order->courier, 'سفارش لغو شد', "سفارش {$order->number} لغو شد و دیگر نیاز به ارسال ندارد.", route('courier.orders.show', $order), 'x-mark');
                    }
                    break;

                default:
                    break;
            }

            $order->save();

            return $order;
        });
    }

    private function releasePortions(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->menu_item_id) {
                MenuItem::query()->whereKey($item->menu_item_id)->where('portions_sold', '>=', $item->qty)->decrement('portions_sold', $item->qty);
            }
        }
    }
}
