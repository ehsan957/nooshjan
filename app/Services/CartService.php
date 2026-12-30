<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    /** @return Collection<int, CartItem> */
    public function items(?User $user): Collection
    {
        return $this->query($user)->with(['menuItem.dish.cook', 'menuItem.dish.category'])->get()
            ->filter(fn (CartItem $i) => $i->menuItem && $i->menuItem->dish)
            ->values();
    }

    public function count(?User $user): int
    {
        return (int) $this->query($user)->sum('qty');
    }

    public function add(int $menuItemId, int $qty = 1, ?string $note = null, ?User $user = null): CartItem
    {
        $qty = max(1, min(20, $qty));
        $menuItem = MenuItem::query()->findOrFail($menuItemId);

        $existing = $this->query($user)->where('menu_item_id', $menuItem->id)->first();

        if ($existing) {
            $existing->qty = min(20, $existing->qty + $qty);
            $existing->note = $note ?: $existing->note;
            $existing->save();

            return $existing;
        }

        return CartItem::query()->create([
            'user_id' => $user?->id,
            'session_id' => $user ? null : Session::getId(),
            'menu_item_id' => $menuItem->id,
            'qty' => $qty,
            'note' => $note,
        ]);
    }

    public function update(int $cartItemId, int $qty, ?User $user = null): void
    {
        $item = $this->query($user)->findOrFail($cartItemId);
        $item->qty = max(1, min(20, $qty));
        $item->save();
    }

    public function remove(int $cartItemId, ?User $user = null): void
    {
        $this->query($user)->whereKey($cartItemId)->delete();
    }

    public function clear(?User $user = null): void
    {
        $this->query($user)->delete();
    }

    /** Move a guest cart into the user's cart right after login. */
    public function mergeSessionIntoUser(User $user): void
    {
        $sessionItems = CartItem::query()->where('session_id', Session::getId())->get();
        foreach ($sessionItems as $item) {
            $existing = CartItem::query()->where('user_id', $user->id)->where('menu_item_id', $item->menu_item_id)->first();
            if ($existing) {
                $existing->increment('qty', $item->qty);
                $item->delete();
            } else {
                $item->update(['user_id' => $user->id, 'session_id' => null]);
            }
        }
    }

    /** Drop items that are no longer orderable (sold out / ended). */
    public function prune(?User $user = null): int
    {
        $removed = 0;
        foreach ($this->items($user) as $item) {
            if ($item->menuItem->orderDeadlinePassed() || $item->menuItem->status !== 'available' || $item->menuItem->serve_date->isBefore(today()) || $item->menuItem->isSoldOut()) {
                $item->delete();
                $removed++;
            }
        }

        return $removed;
    }

    private function query(?User $user)
    {
        $query = CartItem::query();

        return $user
            ? $query->where('user_id', $user->id)
            : $query->whereNull('user_id')->where('session_id', Session::getId());
    }
}
