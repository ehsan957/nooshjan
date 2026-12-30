<?php

namespace App\Http\Controllers\Cook;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends CookBaseController
{
    public function index()
    {
        $reviews = $this->cook()->reviews()->with('user', 'order')->latest()->paginate(10);

        return view('cook.reviews', ['reviews' => $reviews]);
    }

    public function reply(Request $request, Review $review)
    {
        abort_unless((int) $review->cook_id === (int) $this->cook()->id, 403);
        $data = $request->validate(['reply' => ['required', 'string', 'min:2', 'max:1000']], [], ['reply' => 'پاسخ']);

        $review->update(['reply' => $data['reply'], 'replied_at' => now()]);

        return back()->with('success', 'پاسخ شما ثبت شد.');
    }
}
