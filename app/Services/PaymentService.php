<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(private WalletService $wallet) {}

    public function create(User $user, int $amount, string $payableType = 'order_group', ?string $groupId = null, ?int $payableId = null): Payment
    {
        return Payment::query()->create([
            'group_id' => $groupId,
            'user_id' => $user->id,
            'payable_type' => $payableType,
            'payable_id' => $payableId,
            'amount' => $amount,
            'driver' => config('services.payment.driver', 'sandbox'),
            'status' => 'pending',
            'token' => Str::random(48),
        ]);
    }

    /** Called by the gateway callback (or the sandbox simulator) after a successful charge. */
    public function markPaid(Payment $payment, ?string $reference = null, ?string $pan = null, ?array $raw = null): Payment
    {
        return DB::transaction(function () use ($payment, $reference, $pan, $raw) {
            $payment = Payment::query()->lockForUpdate()->find($payment->id);
            if (! $payment->isPending()) {
                return $payment;
            }

            $payment->update([
                'status' => 'paid',
                'reference' => $reference,
                'card_pan' => $pan,
                'raw' => $raw,
                'paid_at' => now(),
            ]);

            $user = User::query()->find($payment->user_id);

            if ($payment->payable_type === 'wallet_topup') {
                $this->wallet->credit($user, $payment->amount, 'topup', 'شارژ کیف پول از درگاه پرداخت', payment: $payment);
                Notifier::send($user, 'شارژ کیف پول', fa_price($payment->amount).' به کیف پول شما اضافه شد.', route('wallet.index'), 'wallet');
            } else {
                $orders = $payment->orders()->where('payment_status', 'unpaid')->get();
                foreach ($orders as $order) {
                    $order->payment_status = 'paid';
                    $order->paid_at = now();
                    $order->appendHistory('paid', 'system');
                    $order->save();

                    $cook = $order->cook?->user;
                    Notifier::send($cook, 'پرداخت سفارش تأیید شد', "پرداخت سفارش {$order->number} با موفقیت انجام شد.", route('cook.orders.show', $order), 'credit-card');

                    if ($order->cook?->auto_accept && $order->status === OrderStatus::Pending->value) {
                        // OrderStateMachine depends on this service, so resolve it lazily to avoid a circular constructor dependency
                        app(OrderStateMachine::class)->transition($order, OrderStatus::Accepted, $cook, 'تأیید خودکار', 'system');
                    }
                }
            }

            return $payment;
        });
    }

    public function markFailed(Payment $payment, ?string $reference = null, ?array $raw = null): Payment
    {
        if (! $payment->isPending()) {
            return $payment;
        }

        $payment->update(['status' => 'failed', 'reference' => $reference, 'raw' => $raw]);

        return $payment;
    }

    /** Refund a paid order to the customer's wallet (works for wallet and gateway payments alike). */
    public function refundOrder(Order $order, string $reason): void
    {
        if ($order->payment_status !== 'paid') {
            return;
        }

        $user = $order->user;
        $amount = $order->total;
        $payment = $order->payments->firstWhere('status', 'paid');

        $this->wallet->credit($user, $amount, 'refund', "بازگشت وجه سفارش {$order->number}", order: $order, payment: $payment);
        $order->update(['payment_status' => 'refunded']);
        $order->appendHistory('refunded', 'system', $reason);

        Notifier::send($user, 'بازگشت وجه', 'مبلغ '.fa_price($amount)." بابت سفارش {$order->number} به کیف پول شما بازگردانده شد.", route('wallet.index'), 'wallet');
    }
}
