<?php

namespace App\Http\Controllers\Cook;

use App\Services\PayoutService;

class PayoutController extends CookBaseController
{
    public function index(PayoutService $payouts)
    {
        $cook = $this->cook();

        return view('cook.payouts', [
            'cook' => $cook,
            'balance' => $payouts->balanceFor($cook),
            'payouts' => $cook->payouts()->latest()->paginate(10),
            'settleable' => $payouts->settleableOrders($cook)->take(15)->get(),
        ]);
    }

    public function request(PayoutService $payouts)
    {
        try {
            $payout = $payouts->request($this->cook());
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'درخواست تسویهٔ '.fa_price($payout->amount).' ثبت شد و مدیر آن را پرداخت می‌کند.');
    }
}
