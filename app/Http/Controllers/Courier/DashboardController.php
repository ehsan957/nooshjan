<?php

namespace App\Http\Controllers\Courier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $courier = auth()->user();
        $profile = $courier->courierProfile;

        $missions = $profile->orders()->with(['cook.user', 'user', 'items'])->whereIn('status', ['ready', 'on_the_way'])->orderBy('id')->get();
        $today = $profile->orders()->whereDate('delivered_at', today())->count();

        $available = Order::query()->where('delivery_mode', 'courier')->whereNull('courier_id')
            ->whereIn('status', ['accepted', 'preparing', 'ready'])
            ->whereHas('cook', fn ($q) => $q->when($profile->city_id, fn ($q2) => $q2->where('city_id', $profile->city_id)))
            ->with(['cook.user', 'items', 'user'])
            ->orderByRaw("CASE WHEN status = 'ready' THEN 0 ELSE 1 END")->orderBy('ready_at')->take(20)->get();

        return view('courier.dashboard', [
            'profile' => $profile,
            'missions' => $missions,
            'available' => $available,
            'today' => $today,
        ]);
    }

    public function toggleDuty()
    {
        $profile = auth()->user()->courierProfile;
        $profile->update(['is_on_duty' => ! $profile->is_on_duty, 'lat' => request('lat') ?: $profile->lat, 'lng' => request('lng') ?: $profile->lng, 'last_location_at' => now()]);

        return back()->with('success', $profile->is_on_duty ? 'حاضر به کار هستید؛ مأموریت‌های جدید به شما نشان داده می‌شود.' : 'وضعیت شما به «غیرفعال» تغییر کرد.');
    }

    public function updateLocation(Request $request)
    {
        $data = $request->validate(['lat' => ['required', 'numeric'], 'lng' => ['required', 'numeric']]);
        auth()->user()->courierProfile->update($data + ['last_location_at' => now()]);

        return back()->with('success', 'موقعیت مکانی به‌روزرسانی شد.');
    }
}
