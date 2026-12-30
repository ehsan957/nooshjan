<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\OrderStateMachine;
use App\Services\Settings;
use Illuminate\Console\Command;

class AutoCancelOrdersCommand extends Command
{
    protected $signature = 'orders:auto-cancel';

    protected $description = 'Cancel orders that were never paid (online) or never accepted by the cook in time';

    public function handle(OrderStateMachine $machine): int
    {
        $minutes = Settings::int('order_auto_cancel_minutes', 30);
        $limit = now()->subMinutes($minutes);

        $stale = Order::query()->where('status', 'pending')
            ->where(function ($q) use ($limit, $minutes) {
                $q->where(fn ($q2) => $q2->where('payment_method', 'online')->where('payment_status', 'unpaid')->where('created_at', '<', $limit->copy()->subMinutes($minutes)))
                    ->orWhere(fn ($q2) => $q2->where('payment_status', '!=', 'unpaid')->where('created_at', '<', $limit))
                    ->orWhere(fn ($q2) => $q2->where('payment_method', 'cash')->where('created_at', '<', $limit));
            })
            ->get();

        foreach ($stale as $order) {
            $reason = $order->payment_status === 'unpaid' && $order->payment_method === 'online'
                ? 'پرداخت آنلاین در زمان مجاز انجام نشد'
                : 'آشپز در زمان مجاز سفارش را تأیید نکرد';

            $machine->transition($order, OrderStatus::Cancelled, null, $reason, 'system');
        }

        $this->info("Orders: {$stale->count()} stale orders cancelled.");

        return self::SUCCESS;
    }
}
