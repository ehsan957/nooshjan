<?php

namespace App\Services\Gateways;

use App\Models\Payment;
use Illuminate\Http\Request;

class SandboxGateway implements PaymentGateway
{
    public function redirectUrl(Payment $payment): string
    {
        return route('payments.show', $payment);
    }

    public function verify(Payment $payment, Request $request): array
    {
        $success = $request->input('result') === 'success';
        $pan = preg_replace('/\D/', '', (string) $request->input('card', ''));
        $pan = strlen($pan) >= 16 ? '****-****-****-'.substr($pan, -4) : '****-****-****-'.random_int(1000, 9999);

        return [
            'success' => $success,
            'reference' => 'SANDBOX-'.now()->format('ymdHis').'-'.random_int(100, 999),
            'card_pan' => $success ? $pan : null,
            'raw' => ['driver' => 'sandbox', 'result' => $success ? 'success' : 'failed-by-user'],
        ];
    }
}
