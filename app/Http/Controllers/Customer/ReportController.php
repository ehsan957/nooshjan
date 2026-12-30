<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CookProfile;
use App\Models\Dish;
use App\Models\Report;
use App\Models\Review;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'subject_type' => ['required', 'in:dish,cook,review'],
            'subject_id' => ['required', 'integer'],
            'reason' => ['required', 'in:inappropriate,fraud,quality,other'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $class = ['dish' => Dish::class, 'cook' => CookProfile::class, 'review' => Review::class][$data['subject_type']];

        Report::query()->create([
            'reporter_id' => $request->user()->id,
            'subject_type' => $class,
            'subject_id' => $data['subject_id'],
            'reason' => $data['reason'],
            'details' => $data['details'] ?? null,
        ]);

        return back()->with('success', 'گزارش شما ثبت شد و تیم پشتیبانی آن را بررسی می‌کند.');
    }
}
