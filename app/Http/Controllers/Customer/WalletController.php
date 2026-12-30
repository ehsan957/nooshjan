<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use App\Services\PointsService;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $transactions = $user->walletTransactions()->with('order')->paginate(15);
        $payments = $user->payments()->where('payable_type', 'wallet_topup')->latest()->take(10)->get();
        $points = app(PointsService::class);

        return view('wallet.index', [
            'user' => $user,
            'transactions' => $transactions,
            'payments' => $payments,
            'nextLevelAt' => $points->nextLevelAt($user),
        ]);
    }

    public function topup(Request $request)
    {
        $request->merge(['amount' => en_digits((string) $request->input('amount'))]);
        $data = $request->validate(['amount' => ['required', 'integer', 'min:10000', 'max:50000000']], [], ['amount' => 'مبلغ']);
        $amount = (int) en_digits((string) $data['amount']);
        $payment = app(PaymentService::class)->create($request->user(), $amount, 'wallet_topup');

        return redirect()->route('payments.show', $payment);
    }

    public function convertPoints(Request $request)
    {
        try {
            $credit = app(PointsService::class)->convert($request->user(), (int) $request->input('points', $request->user()->loyalty_points));
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', fa_price($credit).' به کیف پول شما اضافه شد.');
    }
}
