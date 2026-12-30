<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use App\Services\AuditService;
use App\Services\PayoutService;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function index(PayoutService $service)
    {
        $payouts = Payout::query()->with(['cook.user', 'processedBy'])->when(request('status'), fn ($q) => $q->where('status', request('status')))->latest('id')->paginate(15)->withQueryString();
        $pendingTotal = (int) Payout::query()->pending()->sum('amount');

        return view('admin.payouts', ['payouts' => $payouts, 'pendingTotal' => $pendingTotal]);
    }

    public function markPaid(PayoutService $service, Request $request, Payout $payout)
    {
        $service->markPaid($payout, $request->user(), $request->input('note'));
        AuditService::log('payout.paid', $payout);

        return back()->with('success', 'تسویه به‌عنوان پرداخت‌شده ثبت شد.');
    }

    public function reject(PayoutService $service, Request $request, Payout $payout)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);
        $service->reject($payout, $request->user(), $data['reason']);
        AuditService::log('payout.rejected', $payout, null, $data);

        return back()->with('info', 'درخواست تسویه رد شد.');
    }
}
