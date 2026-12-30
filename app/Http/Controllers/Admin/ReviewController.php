<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::query()->with(['user', 'cook', 'order'])->when(request('status'), fn ($q) => $q->where('status', request('status')))->latest('id')->paginate(15)->withQueryString();

        return view('admin.reviews', ['reviews' => $reviews]);
    }

    public function status(Illuminate\Http\Request $request, Review $review)
    {
        $review->update(['status' => $request->input('status') === 'approved' ? 'approved' : 'rejected']);
        \App\Http\Controllers\Customer\ReviewController::recalculateCookRating($review->cook_id);

        return back()->with('success', 'وضعیت نظر تغییر کرد.');
    }

    public function destroy(Review $review)
    {
        $review->update(['status' => 'rejected']);
        \App\Http\Controllers\Customer\ReviewController::recalculateCookRating($review->cook_id);

        return back()->with('info', 'نظر حذف شد.');
    }
}
