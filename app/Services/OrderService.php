<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Address;
use App\Models\CookProfile;
use App\Models\Coupon;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class OrderService
{
    public function __construct(
        private CartService $cart,
        private DeliveryFeeCalculator $fees,
        private CouponService $coupons,
        private WalletService $wallet,
        private PaymentService $payments,
        private OrderStateMachine $stateMachine,
    ) {}

    /**
     * Turn the cart into one order per cook (grouped by a shared group_id).
     *
     * $input: ['address_id' => ?, 'coupon' => ?, 'note' => ?, 'modes' => [cook_id => mode], 'methods' => [cook_id => method]]
     *
     * @throws ValidationException|RuntimeException
     */
    public function checkout(User $user, array $input): array
    {
        $items = $this->cart->items($user);
        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'سبد خرید شما خالی است.']);
        }

        $address = null;
        if (! empty($input['address_id'])) {
            $address = Address::query()->where('user_id', $user->id)->find($input['address_id']);
            if (! $address) {
                throw ValidationException::withMessages(['address_id' => 'آدرس انتخاب‌شده معتبر نیست.']);
            }
        }

        $groupSubtotal = (int) $items->sum(fn ($i) => $i->lineTotal());
        $coupon = $this->coupons->validate($input['coupon'] ?? null, $user, $groupSubtotal);

        $result = DB::transaction(function () use ($user, $items, $address, $coupon, $input, $groupSubtotal) {
            // Group cart lines per cook and lock the menu items so portions cannot be oversold.
            $menuIds = $items->pluck('menu_item_id')->unique()->all();
            MenuItem::query()->whereIn('id', $menuIds)->lockForUpdate()->get();

            $byCook = $items->groupBy('menuItem.cook_id');
            $groupId = (string) Str::uuid();
            $orders = new Collection;

            foreach ($byCook as $cookId => $lines) {
                /** @var CookProfile $cook */
                $cook = CookProfile::query()->find($cookId);
                $this->guardCook($cook, $lines);

                $mode = $input['modes'][$cookId] ?? ($cook->allowedDeliveryModes()[0] ?? 'pickup');
                $method = $input['methods'][$cookId] ?? ($cook->allowedPaymentMethods()[0] ?? 'cash');
                $this->guardChoices($cook, $mode, $method, $address);

                $subtotal = (int) $lines->sum(fn ($i) => $i->lineTotal());
                $discount = 0;
                $fee = 0;
                $readyAt = null;

                if ($mode === 'courier') {
                    $calc = $this->fees->calculate($cook, $subtotal, $address?->toSnapshot());
                    if (! $calc['allowed']) {
                        throw ValidationException::withMessages(['address_id' => $calc['reason']]);
                    }
                    $fee = $calc['fee'];
                }

                $order = new Order([
                    'group_id' => $groupId,
                    'number' => $this->nextNumber(),
                    'user_id' => $user->id,
                    'cook_id' => $cook->id,
                    'status' => OrderStatus::Pending->value,
                    'delivery_mode' => $mode,
                    'payment_method' => $method,
                    'payment_status' => 'unpaid',
                    'subtotal' => $subtotal,
                    'discount' => 0,
                    'delivery_fee' => $fee,
                    'total' => 0,
                    'commission' => 0,
                    'cook_payout' => 0,
                    'coupon_code' => $coupon?->code,
                    'address' => $mode === 'courier' ? $address?->toSnapshot() : [
                        'label' => 'تحویل حضوری',
                        'recipient_name' => $address?->recipient_name ?: $user->name,
                        'recipient_mobile' => $address?->recipient_mobile ?: $user->mobile,
                        'city' => $cook->city?->name,
                        'address' => $cook->address,
                        'lat' => $cook->lat,
                        'lng' => $cook->lng,
                    ],
                    'recipient_name' => $address?->recipient_name ?: $user->name,
                    'recipient_mobile' => $address?->recipient_mobile ?: $user->mobile,
                    'note' => $input['note'] ?? null,
                    'serve_date' => $lines->first()->menuItem->serve_date,
                    'ready_at' => null,
                    'history' => [[
                        'status' => 'pending',
                        'at' => now()->toDateTimeString(),
                        'by' => 'user',
                        'note' => 'سفارش ثبت شد',
                    ]],
                ]);

                $order->setRelation('cook', $cook);
                $order->setRelation('user', $user);
                $order->save();

                foreach ($lines as $line) {
                    /** @var MenuItem $menu */
                    $menu = $line->menuItem;
                    if ($menu->status !== 'available' || $menu->remaining() < $line->qty) {
                        throw ValidationException::withMessages(['cart' => "ظرفیت «{$menu->dish?->name}» تمام شده است."]);
                    }
                    $menu->increment('portions_sold', $line->qty);
                    $menu->dish?->increment('sales_count', $line->qty);

                    OrderItem::query()->create([
                        'order_id' => $order->id,
                        'menu_item_id' => $menu->id,
                        'dish_id' => $menu->dish_id,
                        'name' => $menu->dish?->name ?? 'غذا',
                        'image' => $menu->photo ?: ($menu->dish?->images[0] ?? null),
                        'price' => $menu->effectivePrice(),
                        'qty' => $line->qty,
                        'total' => $line->lineTotal(),
                        'note' => $line->note,
                    ]);

                    $itemReady = $menu->readyAt();
                    $readyAt = $readyAt ? $readyAt->min($itemReady) : $itemReady;
                }

                $order->ready_at = $readyAt && $readyAt->isFuture() ? $readyAt : now()->addMinutes(max(10, $cook->preparation_minutes));
                $orders->push($order);
            }

            // Spread the coupon discount over the orders proportionally to their subtotal.
            if ($coupon) {
                $this->spreadDiscount($orders, $groupSubtotal, $coupon);
            }

            foreach ($orders as $order) {
                /** @var Order $order */
                $net = $order->subtotal - $order->discount;
                $order->commission = (int) round($net * $order->cook->commissionRate() / 100);
                $order->cook_payout = $net - $order->commission;
                $order->total = $net + $order->delivery_fee;
                $order->save();

                if ($coupon && $order->discount > 0) {
                    $this->coupons->recordUsage($coupon, $user, $order, $order->discount);
                }
            }

            $grandTotal = (int) $orders->sum('total');
            $onlineOrders = $orders->filter(fn (Order $o) => $o->payment_method === 'online');
            $walletOrders = $orders->filter(fn (Order $o) => $o->payment_method === 'wallet');
            $payment = null;

            if ($walletOrders->isNotEmpty()) {
                $amount = (int) $walletOrders->sum('total');
                $this->wallet->debit($user, $amount, 'payment', 'پرداخت سفارش از کیف پول');
                $walletOrders->each(fn (Order $o) => $o->update(['payment_status' => 'paid', 'paid_at' => now()]));
            }

            if ($onlineOrders->isNotEmpty()) {
                $payment = $this->payments->create($user, (int) $onlineOrders->sum('total'), 'order_group', $groupId);
            }

            $this->cart->clear($user);

            return ['orders' => $orders, 'payment' => $payment, 'total' => $grandTotal];
        });

        // Post-checkout notifications (outside the DB transaction on purpose)
        foreach ($result['orders'] as $order) {
            $cookUser = $order->cook?->user;
            $paid = $order->payment_status === 'paid';
            Notifier::send($cookUser, 'سفارش جدید', 'سفارش '.fa_digits($order->number).' ثبت شد'.($paid ? ' و پرداخت آن انجام شد.' : ($order->payment_method === 'online' ? ' (در انتظار پرداخت آنلاین)' : ' (پرداخت نقدی)')).'.', route('cook.orders.show', $order), 'receipt-percent');

            if ($order->payment_method === 'cash') {
                Notifier::send($user, 'سفارش ثبت شد', "سفارش {$order->number} ثبت شد و در انتظار تأیید آشپز است. مبلغ ".fa_price($order->total).' هنگام تحویل پرداخت می‌شود.', $order->url(), 'receipt-percent');
            } elseif ($paid) {
                Notifier::send($user, 'سفارش ثبت شد', "سفارش {$order->number} ثبت و از کیف پول پرداخت شد.", $order->url(), 'receipt-percent');
                if ($order->cook?->auto_accept) {
                    $this->stateMachine->transition($order, OrderStatus::Accepted, $cookUser, 'تأیید خودکار', 'system');
                }
            }
        }

        return $result;
    }

    /** Split a discount proportionally (largest remainder) so the parts always add up to the whole. */
    private function spreadDiscount(Collection $orders, int $groupSubtotal, Coupon $coupon): void
    {
        $total = $coupon->discountFor($groupSubtotal);
        if ($total <= 0) {
            return;
        }

        $total = min($total, $groupSubtotal);
        $exact = $orders->map(fn (Order $o) => $groupSubtotal > 0 ? $o->subtotal / $groupSubtotal * $total : 0);
        $floors = $exact->map(fn (float $v) => (int) floor($v));
        $remainder = $total - (int) $floors->sum();

        $exact->keys()->sortByDesc(fn ($k) => $exact[$k] - $floors[$k])->take($remainder)->each(fn ($k) => $floors[$k]++);

        foreach ($orders as $i => $order) {
            $order->discount = min($floors[$i], $order->subtotal);
        }
    }

    private function guardCook(?CookProfile $cook, Collection $lines): void
    {
        if (! $cook || $cook->status !== 'approved' || ! $cook->is_open) {
            throw ValidationException::withMessages(['cart' => 'آشپزخانهٔ '.$lines->first()->menuItem->dish?->cook?->kitchen_name.' هم‌اکنون سفارش نمی‌پذیرد.']);
        }

        foreach ($lines as $line) {
            $menu = $line->menuItem;
            if ($menu->orderDeadlinePassed() || $menu->status !== 'available' || $menu->serve_date->isBefore(today()) || $menu->remaining() < $line->qty) {
                throw ValidationException::withMessages(['cart' => "«{$menu->dish?->name}» دیگر قابل سفارش نیست (ظرفیت تمام یا زمان سفارش گذشته است)."]);
            }
        }
    }

    private function guardChoices(CookProfile $cook, string $mode, string $method, ?Address $address): void
    {
        if (! in_array($mode, $cook->allowedDeliveryModes(), true)) {
            throw ValidationException::withMessages(['modes' => 'این آشپزخانهٔ روش تحویل انتخاب‌شده را ندارد.']);
        }

        if (! in_array($method, $cook->allowedPaymentMethods(), true)) {
            throw ValidationException::withMessages(['methods' => 'این آشپزخانهٔ روش پرداخت انتخاب‌شده را ندارد.']);
        }

        if ($mode === 'courier' && ! $address) {
            throw ValidationException::withMessages(['address_id' => 'برای ارسال با پیک، آدرس تحویل را انتخاب کنید.']);
        }
    }

    public function nextNumber(): string
    {
        do {
            $number = 'NJ-'.now()->format('ymd').'-'.random_int(1000, 9999);
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }

    public function assignCourier(Order $order, User $courier, ?User $actor = null): Order
    {
        $order->courier_id = $courier->id;
        $order->courier_assigned_at = now();
        $order->appendHistory('courier_assigned', $actor ? 'user' : 'system', 'پیک: '.$courier->name);
        $order->save();

        Notifier::send($order->user, 'پیک تعیین شد', "سفارش {$order->number} به پیک {$courier->name} سپرده شد.", $order->url(), 'truck');
        Notifier::send($order->cook?->user, 'پیک تعیین شد', "برای سفارش {$order->number} پیک تعیین شد: {$courier->name}.", route('cook.orders.show', $order), 'truck');

        return $order;
    }

    /** Pick the closest on-duty courier (same city) with spare capacity. */
    public function autoAssignCourier(Order $order): void
    {
        $courier = $this->nearestCourier($order);
        if ($courier) {
            $this->assignCourier($order, $courier);
            Notifier::send($courier, 'مأموریت جدید', "سفارش {$order->number} به شما اختصاص یافت.", route('courier.orders.show', $order), 'truck');
        }
    }

    public function nearestCourier(Order $order): ?User
    {
        $cook = $order->cook;
        $candidates = User::query()
            ->whereHas('roles', fn ($q) => $q->where('code', 'courier'))
            ->where('status', 'active')
            ->whereHas('courierProfile', fn ($q) => $q->where('status', 'approved')->where('is_on_duty', true)
                ->when($cook?->city_id, fn ($q2) => $q2->where('city_id', $cook->city_id)))
            ->with('courierProfile')
            ->get()
            ->filter(fn (User $u) => $u->courierProfile->activeDeliveries()->count() < 3);

        if ($candidates->isEmpty()) {
            return null;
        }

        if ($cook?->lat && $cook?->lng) {
            $candidates = $candidates->sortBy(fn (User $u) => $this->distanceKm($cook->lat, $cook->lng, $u->courierProfile->lat, $u->courierProfile->lng));
        }

        return $candidates->first();
    }

    private function distanceKm($lat1, $lng1, $lat2, $lng2): float
    {
        if ($lat2 === null || $lng2 === null) {
            return 999.0;
        }
        $a = sin(deg2rad($lat2 - $lat1) / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin(deg2rad($lng2 - $lng1) / 2) ** 2;

        return 6371 * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
