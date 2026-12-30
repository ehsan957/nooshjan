<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use App\Models\MenuItem;
use App\Models\Review;

class DishController extends Controller
{
    public function show(Dish $dish)
    {
        $dish->load(['cook.user', 'cook.city', 'category', 'menuItems' => fn ($q) => $q->live()->orderBy('serve_date')->orderBy('ready_from')]);
        abort_unless($dish->status === 'approved' && $dish->is_active && $dish->cook?->status === 'approved', 404);

        $dish->increment('views_count');

        $reviews = Review::query()->approved()->where('cook_id', $dish->cook_id)->with('user')->latest()->take(6)->get();
        $related = MenuItem::query()->live()->today()->whereHas('dish', fn ($q) => $q->where('category_id', $dish->category_id)->where('dishes.id', '!=', $dish->id))
            ->with(['dish', 'cook'])->whereHas('cook', fn ($q) => $q->visible())->take(4)->get();

        return view('home.dish', [
            'dish' => $dish,
            'reviews' => $reviews,
            'related' => $related,
            'favorited' => $dish->isFavoritedBy(auth()->user()),
            'followed' => $dish->cook->isFollowedBy(auth()->user()),
        ]);
    }
}
