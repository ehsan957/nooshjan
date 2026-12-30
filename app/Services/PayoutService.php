<?php

namespace App\Services;

use App\Models\CookProfile;
use App\Models\Order;
use App\Models\Payout;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PayoutService
{
    /** Orders (completed with money handled by the platform, or cash orders owing commission) not yet in any payout. */
    public function settleableOrders(CookProfile $cook)
    {
        $inPayouts = Payout::query()->where('cook_id', $cook->id)->get()->flatMap(fn (Payout $p) => $p->order_ids ?? [])->all();

        $query = Order::query()
            ->where('cook_id', $cook->id)
            ->where('status', 'completed')
            ->where(fn ($q) => $q->where('payment_status', 'paid')->orWhere(fn ($q2) => $q2->where('payment_method', 'cash')->where('cash_collected', true)));

        if ($inPayouts) {
            $query->whereNotIn('id', $inPayouts);
        }

        return $query->orderBy('completed_at');
    }

    /** @return array{balance: int, receivable: int, commission_owed: int, orders_count: int, order_ids: array<int>} */
    public function balanceFor(CookProfile $cook): array
    {
        $orders = $this->settleableOrders($cook)->get();

        $receivable = (int) $orders->where('payment_method', '!=', 'cash')->sum('cook_payout');
        $owed = (int) $orders->where('payment_method', 'cash')->sum('commission');

        return [
            'balance' => $receivable - $owed,
            'receivable' => $receivable,
            'commission_owed' => $owed,
            'orders_count' => $orders->count(),
            'order_ids' => $orders->pluck('id')->values()->all(),
        ];
    }

    public function request(CookProfile $cook): Payout
    {
        $balance = $this->balanceFor($cook);
        if ($balance['balance'] <= 0) {
            throw new InvalidArgumentException('مبلغ قابل تسویه‌ای وجود ندارد.');
        }

        if (Payout::query()->where('cook_id', $cook->id)->pending()->exists()) {
            throw new InvalidArgumentException('یک درخواست تسویهٔ در انتظار پرداخت دارید.');
        }

        return Payout::query()->create([
            'cook_id' => $cook->id,
            'amount' => $balance['balance'],
            'status' => 'pending',
            'method' => 'bank',
            'sheba' => $cook->sheba,
            'card_number' => $cook->card_number,
            'orders_count' => $balance['orders_count'],
            'order_ids' => $balance['order_ids'],
        ]);
    }

    public function markPaid(Payout $payout, User $admin, ?string $note = null): Payout
    {
        return DB::transaction(function () use ($payout, $admin, $note) {
            $payout->update([
                'status' => 'paid',
                'processed_by' => $admin->id,
                'processed_at' => now(),
                'note' => $note ?: $payout->note,
            ]);

            Notifier::send($payout->cook?->user, 'تسویه انجام شد', 'مبلغ '.fa_price($payout->amount).' به حساب بانکی شما واریز شد.', route('cook.payouts.index'), 'banknotes');

            return $payout;
        });
    }

    public function reject(Payout $payout, User $admin, string $reason): Payout
    {
        $payout->update(['status' => 'rejected', 'processed_by' => $admin->id, 'processed_at' => now(), 'note' => $reason]);
        Notifier::send($payout->cook?->user, 'درخواست تسویه رد شد', $reason, route('cook.payouts.index'), 'banknotes');

        return $payout;
    }
}
