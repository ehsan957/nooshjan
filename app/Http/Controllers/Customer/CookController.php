<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CookProfile;
use App\Models\Review;

class CookController extends Controller
{
    public function show(CookProfile $cook)
    {
        abort_unless($cook->status === 'approved', 404);
        $cook->load(['user', 'city']);

        $menu = $cook->menuItems()->live()->with('dish')->orderBy('serve_date')->orderBy('ready_from')->get();
        $dishes = $cook->dishes()->visible()->with('category')->orderByDesc('sales_count')->get();
        $reviews = Review::query()->approved()->where('cook_id', $cook->id)->with('user', 'order')->latest()->paginate(6);

        return view('home.cook', [
            'cook' => $cook,
            'menu' => $menu,
            'dishes' => $dishes,
            'reviews' => $reviews,
            'followed' => $cook->isFollowedBy(auth()->user()),
        ]);
    }

    public function follow(CookProfile $cook)
    {
        $user = auth()->user();
        $existing = $cook->followers()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $cook->decrement('followers_count');
            $message = 'دنبال کردن '.$cook->kitchen_name.' متوقف شد.';
        } else {
            $cook->followers()->create(['user_id' => $user->id]);
            $cook->increment('followers_count');
            $message = 'حالا آخرین غذاهای '.$cook->kitchen_name.' را زودتر از همه می‌بینید.';
        }

        return back()->with('success', $message);
    }
}
