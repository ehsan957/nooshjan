<?php

namespace App\Policies;

use App\Models\MenuItem;
use App\Models\User;

class MenuItemPolicy
{
    public function update(User $user, MenuItem $item): bool
    {
        return $user->isAdmin() || (int) $item->cook_id === (int) $user->cookProfile?->id;
    }

    public function delete(User $user, MenuItem $item): bool
    {
        return $this->update($user, $item);
    }
}
