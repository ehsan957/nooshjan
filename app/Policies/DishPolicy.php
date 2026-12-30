<?php

namespace App\Policies;

use App\Models\Dish;
use App\Models\User;

class DishPolicy
{
    public function update(User $user, Dish $dish): bool
    {
        return $user->isAdmin() || (int) $dish->cook_id === (int) $user->cookProfile?->id;
    }

    public function delete(User $user, Dish $dish): bool
    {
        return $this->update($user, $dish);
    }
}
