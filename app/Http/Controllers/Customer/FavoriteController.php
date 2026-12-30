<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CookProfile;
use App\Models\Dish;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:dish,cook'],
            'id' => ['required', 'integer'],
        ]);

        $model = $data['type'] === 'dish' ? Dish::query()->approved()->find($data['id']) : CookProfile::query()->approved()->find($data['id']);
        abort_unless($model, 404);

        $user = $request->user();
        $existing = $model->favorites()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $message = 'از علاقه‌مندی‌ها حذف شد.';
        } else {
            $model->favorites()->create(['user_id' => $user->id]);
            $message = 'به علاقه‌مندی‌ها اضافه شد.';
        }

        return back()->with('success', $message);
    }

    public function index()
    {
        $favorites = auth()->user()->favorites()->with('favorable')->latest()->get();
        $dishes = $favorites->where('favorable_type', Dish::class)->pluck('favorable')->filter();
        $cooks = $favorites->where('favorable_type', CookProfile::class)->pluck('favorable')->filter();

        return view('favorites.index', compact('dishes', 'cooks'));
    }
}
