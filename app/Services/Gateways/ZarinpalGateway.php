<?php

namespace App\Services\Gateways;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Zarinpal (payment.zarinpal.com) v4 REST integration.
 * Enable with PAYMENT_DRIVER=zarinpal and ZARINPAL_MERCHANT in .env.
 */
class ZarinpalGateway implements PaymentGateway
{
    public function redirectUrl(Payment $payment): string
    {
        $response = Http::acceptJson()->timeout(20)->post('https://payment.zarinpal.com/pg/v4/payment/request.json', [
            'merchant_id' => config('services.payment.zarinpal_merchant'),
            'amount' => $payment->amount * 10, // Zarinpal expects Rials
            'callback_url' => route('payments.callback', ['token' => $payment->token]),
            'description' => 'پرداخت در نوش‌جان',
            'metadata' => ['payment_id' => $payment->id],
        ]);

        $authority = $response->json('data.authority');

        if (! $authority) {
            Log::channel('stack')->error('Zarinpal request failed', ['response' => $response->json()]);
            throw new \RuntimeException('اتصال به درگاه پرداخت برقرار نشد. لطفاً دوباره تلاش کنید.');
        }

        $payment->update(['raw' => ['authority' => $authority]]);

        return 'https://payment.zarinpal.com/pg/StartPay/'.$authority;
    }

    public function verify(Payment $payment, Request $request): array
    {
        $authority = $request->input('Authority');
        $stored = $payment->raw['authority'] ?? null;

        if ($request->input('Status') !== 'OK' || ! $authority || $authority !== $stored) {
            return ['success' => false, 'reference' => $authority, 'card_pan' => null, 'raw' => $request->all()];
        }

        $response = Http::acceptJson()->timeout(20)->post('https://payment.zarinpal.com/pg/v4/payment/verify.json', [
            'merchant_id' => config('services.payment.zarinpal_merchant'),
            'amount' => $payment->amount * 10,
            'authority' => $authority,
        ]);

        $data = $response->json('data');
        $code = (int) $response->json('errors.code');

        // code 101 = already verified (treated as success), 100 / 101 are the success codes
        $success = $response->json('errors.code') === null || $code === 101;

        return [
            'success' => $success && ! empty($data['ref_id']),
            'reference' => 'ZP-'.$data['ref_id'],
            'card_pan' => $data['card_pan'] ?? null,
            'raw' => ['verify' => $response->json(), 'callback' => $request->all()],
        ];
    }
}
