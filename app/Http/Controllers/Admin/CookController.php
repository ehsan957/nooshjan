<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CookProfile;
use App\Models\CourierProfile;
use App\Services\AuditService;
use App\Services\Notifier;
use App\Services\PayoutService;
use Illuminate\Http\Request;

class CookController extends Controller
{
    public function index()
    {
        $cooks = CookProfile::query()->with(['user', 'city'])->when(request('status'), fn ($q) => $q->where('status', request('status')))->latest('id')->paginate(15)->withQueryString();

        return view('admin.cooks', ['cooks' => $cooks]);
    }

    public function show(CookProfile $cook)
    {
        $cook->load(['user', 'city', 'dishes', 'reviews.user']);
        $balance = app(PayoutService::class)->balanceFor($cook);

        return view('admin.cooks-show', ['cook' => $cook, 'balance' => $balance]);
    }

    public function approve(CookProfile $cook)
    {
        $cook->update(['status' => 'approved', 'verified_at' => now(), 'reject_reason' => null]);
        $cook->user->assignRole('cook');
        AuditService::log('cook.approved', $cook);
        Notifier::send($cook->user, 'آشپزخانهٔ شما تأیید شد', 'درخواست شما تأیید شد. حالا می‌توانید غذا بگذارید و سفارش بگیرید.', route('cook.dashboard'), 'check-circle');

        return back()->with('success', 'آشپزخانه تأیید شد.');
    }

    public function reject(Request $request, CookProfile $cook)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);
        $cook->update(['status' => 'rejected', 'reject_reason' => $data['reason']]);
        $cook->user->removeRole('cook');
        AuditService::log('cook.rejected', $cook, null, ['reason' => $data['reason']]);
        Notifier::send($cook->user, 'درخواست آشپزخانه رد شد', 'دلیل: '.$data['reason'], route('cook.pending'), 'x-mark');

        return back()->with('info', 'درخواست رد شد.');
    }

    public function suspend(Request $request, CookProfile $cook)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);
        $cook->update(['status' => 'suspended', 'reject_reason' => $data['reason']]);
        AuditService::log('cook.suspended', $cook, null, ['reason' => $data['reason']]);
        Notifier::send($cook->user, 'آشپزخانهٔ شما تعلیق شد', 'فعالیت آشپزخانهٔ شما تا اطلاع بعدی متوقف شد. دلیل: '.$data['reason'], null, 'shield-check');

        return back()->with('info', 'آشپزخانه تعلیق شد.');
    }

    public function commission(Request $request, CookProfile $cook)
    {
        $data = $request->validate(['commission_rate' => ['nullable', 'numeric', 'min:0', 'max:60']]);
        $cook->update(['commission_rate' => $data['commission_rate'] !== null && $data['commission_rate'] !== '' ? $data['commission_rate'] : null]);
        AuditService::log('cook.commission', $cook, null, $data);

        return back()->with('success', 'درصد کارمزد این آشپزخانه ذخیره شد.');
    }

    // ---------- couriers ----------
    public function couriers()
    {
        $couriers = CourierProfile::query()->with(['user', 'city'])->when(request('status'), fn ($q) => $q->where('status', request('status')))->latest('id')->paginate(15)->withQueryString();

        return view('admin.couriers', ['couriers' => $couriers]);
    }

    public function approveCourier(CourierProfile $courier)
    {
        $courier->update(['status' => 'approved', 'reject_reason' => null]);
        $courier->user->assignRole('courier');
        AuditService::log('courier.approved', $courier);
        Notifier::send($courier->user, 'درخواست پیک تأیید شد', 'حالا می‌توانید وارد پنل پیک شوید و مأموریت بپذیرید.', route('courier.dashboard'), 'check-circle');

        return back()->with('success', 'پیک تأیید شد.');
    }

    public function rejectCourier(Request $request, CourierProfile $courier)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);
        $courier->update(['status' => 'rejected', 'reject_reason' => $data['reason']]);
        $courier->user->removeRole('courier');
        AuditService::log('courier.rejected', $courier, null, ['reason' => $data['reason']]);
        Notifier::send($courier->user, 'درخواست پیک رد شد', 'دلیل: '.$data['reason'], route('courier.pending'), 'x-mark');

        return back()->with('info', 'درخواست رد شد.');
    }
}
