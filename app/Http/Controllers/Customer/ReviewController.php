<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\CookProfile;
use App\Models\Order;
use App\Models\Review;
use App\Services\Notifier;
use App\Services\Settings;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function store(ReviewRequest $request, Order $order)
    {
        Gate::authorize('review', $order);
        $data = $request->validated();
        $needsApproval = Settings::bool('review_requires_approval', false);

        $review = Review::query()->create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'cook_id' => $order->cook_id,
            'rating' => $data['rating'],
            'food_rating' => $data['food_rating'] ?? null,
            'delivery_rating' => $order->isPickup() ? null : ($data['delivery_rating'] ?? null),
            'packaging_rating' => $data['packaging_rating'] ?? null,
            'comment' => $data['comment'] ?? null,
            'status' => $needsApproval ? 'pending' : 'approved',
            'is_anonymous' => $request->boolean('is_anonymous'),
        ]);

        $order->update(['is_rated' => true]);
        $this->recalculateCookRating($order->cook_id);

        if ($data['food_rating'] ?? null) {
            foreach ($order->items as $item) {
                $dish = $item->dish;
                if ($dish) {
                    $dish->rating_avg = round((($dish->rating_avg * $dish->rating_count) + $data['food_rating']) / ($dish->rating_count + 1), 2);
                    $dish->rating_count++;
                    $dish->save();
                }
            }
        }

        Notifier::send($order->cook?->user, 'نظر جدید', 'مشتری برای سفارش '.$order->number.' نظر ثبت کرد.', route('cook.reviews.index'), 'star', null, 'reviews');

        return redirect()->route('orders.show', $order)->with('success', $needsApproval ? 'نظر شما ثبت شد و پس از تأیید منتشر می‌شود.' : 'ممنون بابت نظر شما!');
    }

    public static function recalculateCookRating(int $cookId): void
    {
        $agg = Review::query()->approved()->where('cook_id', $cookId)->selectRaw('count(*) as c, avg(rating) as a')->first();
        CookProfile::query()->whereKey($cookId)->update([
            'rating_count' => $agg->c,
            'rating_avg' => $agg->c ? round($agg->a, 2) : 0,
        ]);
    }
}
