<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;

class PointsService
{
    public function award(Order $order): int
    {
        $per = Settings::int('loyalty_point_per_toman', 10000);
        if ($per <= 0 || $order->total <= 0) {
            return 0;
        }

        $points = intdiv($order->total, $per);
        if ($points > 0) {
            $order->user()->first()?->increment('loyalty_points', $points);
        }

        return $points;
    }

    /** Convert whole steps of points into wallet credit. */
    public function convert(User $user, int $points): int
    {
        $step = max(1, Settings::int('points_credit_step', 100));
        $value = Settings::int('points_credit_value', 15000);
        $steps = intdiv($points, $step);

        if ($steps < 1) {
            throw new \InvalidArgumentException('حداقل '.fa_num($step).' امتیاز برای تبدیل لازم است.');
        }

        if ($user->loyalty_points < $steps * $step) {
            throw new \InvalidArgumentException('امتیاز کافی ندارید.');
        }

        $use = $steps * $step;
        $credit = $steps * $value;

        $user->decrement('loyalty_points', $use);
        app(WalletService::class)->credit($user, $credit, 'points', 'تبدیل '.fa_num($use).' امتیاز وفاداری');

        return $credit;
    }

    public function nextLevelAt(User $user): int
    {
        $step = max(1, Settings::int('points_credit_step', 100));

        return (intdiv($user->loyalty_points, $step) + 1) * $step;
    }
}
