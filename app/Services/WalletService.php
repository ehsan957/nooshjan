<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class WalletService
{
    public function credit(User $user, int $amount, string $type, ?string $description = null, ?Order $order = null, ?Payment $payment = null, ?int $adminId = null): WalletTransaction
    {
        if ($amount <= 0) {
            throw new RuntimeException('مبلغ اعتبار باید مثبت باشد.');
        }

        return $this->apply($user, $amount, $type, $description, $order, $payment, $adminId);
    }

    /**
     * @throws RuntimeException when the balance is insufficient
     */
    public function debit(User $user, int $amount, string $type, ?string $description = null, ?Order $order = null, ?Payment $payment = null, ?int $adminId = null): WalletTransaction
    {
        if ($amount <= 0) {
            throw new RuntimeException('مبلغ برداشت باید مثبت باشد.');
        }

        return DB::transaction(function () use ($user, $amount, $type, $description, $order, $payment, $adminId) {
            $fresh = User::query()->lockForUpdate()->find($user->id);
            if (! $fresh || $fresh->wallet_balance < $amount) {
                throw new RuntimeException('موجودی کیف پول کافی نیست.');
            }

            return $this->apply($fresh, -$amount, $type, $description, $order, $payment, $adminId);
        });
    }

    private function apply(User $user, int $signedAmount, string $type, ?string $description, ?Order $order, ?Payment $payment, ?int $adminId): WalletTransaction
    {
        return DB::transaction(function () use ($user, $signedAmount, $type, $description, $order, $payment, $adminId) {
            $fresh = User::query()->lockForUpdate()->find($user->id);
            $fresh->wallet_balance += $signedAmount;
            $fresh->save();

            $tx = WalletTransaction::query()->create([
                'user_id' => $fresh->id,
                'amount' => $signedAmount,
                'type' => $type,
                'balance_after' => $fresh->wallet_balance,
                'description' => $description,
                'order_id' => $order?->id,
                'payment_id' => $payment?->id,
                'admin_id' => $adminId,
            ]);

            $user->wallet_balance = $fresh->wallet_balance;
            $user->setRelation('walletTransactions', null);

            return $tx;
        });
    }
}
