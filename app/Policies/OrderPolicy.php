<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderStateMachine;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin()
            || (int) $order->user_id === (int) $user->id
            || (int) $order->cook?->user_id === (int) $user->id
            || ($order->courier_id && (int) $order->courier_id === (int) $user->id);
    }

    public function transition(User $user, Order $order, OrderStatus $to): bool
    {
        return app(OrderStateMachine::class)->can($user, $order, $to);
    }

    public function review(User $user, Order $order): bool
    {
        return (int) $order->user_id === (int) $user->id && $order->canBeReviewed();
    }

    public function reorder(User $user, Order $order): bool
    {
        return (int) $order->user_id === (int) $user->id && ! $order->isCancelled();
    }
}
