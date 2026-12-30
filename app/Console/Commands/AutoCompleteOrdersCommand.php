<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\OrderStateMachine;
use App\Services\Settings;
use Illuminate\Console\Command;

class AutoCompleteOrdersCommand extends Command
{
    protected $signature = 'orders:auto-complete';

    protected $description = 'Complete delivered orders after the configured hours if the customer has not confirmed';

    public function handle(OrderStateMachine $machine): int
    {
        $hours = Settings::int('auto_complete_hours', 12);
        $orders = Order::query()->where('status', 'delivered')->where('delivered_at', '<', now()->subHours($hours))->get();

        foreach ($orders as $order) {
            $machine->transition($order, OrderStatus::Completed, null, 'تأیید خودکار پس از تحویل', 'system');
        }

        $this->info("Orders: {$orders->count()} delivered orders auto-completed.");

        return self::SUCCESS;
    }
}
