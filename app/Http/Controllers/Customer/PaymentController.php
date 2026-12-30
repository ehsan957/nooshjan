<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Gateways\ZarinpalGateway;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    /** The gateway page. With the sandbox driver it is a local simulator; otherwise the customer is redirected to the bank. */
    public function show(Payment $payment)
    {
        Gate::authorize('view', $payment);
        abort_unless($payment->isPending(), 404, 'این پرداخت دیگر در انتظار پرداخت نیست.');

        if (config('services.payment.driver') !== 'sandbox') {
            return redirect()->to(app(ZarinpalGateway::class)->redirectUrl($payment));
        }

        $orders = $payment->orders()->with('cook')->get();

        return view('payments.show', ['payment' => $payment, 'orders' => $orders, 'isTopup' => $payment->payable_type === 'wallet_topup']);
    }

    public function simulate(Payment $payment, Request $request)
    {
        Gate::authorize('view', $payment);
        abort_unless(config('services.payment.driver') === 'sandbox' && $payment->isPending(), 404);

        $data = $request->validate([
            'result' => ['required', 'in:success,fail'],
            'card' => ['nullable', 'string', 'max:30'],
        ]);

        if ($data['result'] === 'fail') {
            $this->payments->markFailed($payment, 'SANDBOX-FAIL', ['result' => 'failed-by-user']);
            $target = $payment->payable_type === 'wallet_topup' ? route('wallet.index') : route('orders.index');

            return redirect($target)->with('error', 'پرداخت انجام نشد. در صورت کسر وجه، مبلغ تا ۷۲ ساعت آینده بازگردانده می‌شود.');
        }

        $pan = preg_replace('/\D/', '', (string) ($data['card'] ?? ''));
        $pan = strlen($pan) >= 16 ? '****-****-****-'.substr($pan, -4) : '****-****-****-'.random_int(1000, 9999);
        $this->payments->markPaid($payment, 'SANDBOX-'.now()->format('ymdHis').'-'.random_int(100, 999), $pan, ['result' => 'success', 'driver' => 'sandbox']);

        if ($payment->payable_type === 'wallet_topup') {
            return redirect()->route('wallet.index')->with('success', 'کیف پول شما شارژ شد.');
        }

        $first = $payment->orders()->first();

        return redirect()->route('orders.show', $first)->with('success', 'پرداخت با موفقیت انجام شد و سفارش شما در صف آماده‌سازی است.');
    }

    /** Gateway callback (Zarinpal). */
    public function callback(Request $request)
    {
        $payment = Payment::query()->where('token', $request->input('token', ''))->firstOrFail();
        $result = app(ZarinpalGateway::class)->verify($payment, $request);

        if (! $result['success']) {
            $this->payments->markFailed($payment, $result['reference'], $result['raw']);
            $target = $payment->payable_type === 'wallet_topup' ? route('wallet.index') : route('orders.index');

            return redirect($target)->with('error', 'پرداخت انجام نشد. در صورت کسر وجه، مبلغ تا ۷۲ ساعت آینده بازگردانده می‌شود.');
        }

        $this->payments->markPaid($payment, $result['reference'], $result['card_pan'], $result['raw']);

        if ($payment->payable_type === 'wallet_topup') {
            return redirect()->route('wallet.index')->with('success', 'کیف پول شما شارژ شد.');
        }

        return redirect()->route('orders.show', $payment->orders()->first())->with('success', 'پرداخت با موفقیت انجام شد.');
    }

    public function topup(Request $request)
    {
        $request->merge(['amount' => en_digits((string) $request->input('amount'))]);
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:10000', 'max:50000000'],
        ], [], ['amount' => 'مبلغ']);

        $amount = (int) en_digits((string) $data['amount']);
        $payment = $this->payments->create($request->user(), $amount, 'wallet_topup');

        return redirect()->route('payments.show', $payment);
    }
}
