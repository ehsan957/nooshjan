<?php

namespace App\Services\Gateways;

use App\Models\Payment;
use Illuminate\Http\Request;

/**
 * Contract for online payment drivers. The sandbox driver simulates a bank page locally;
 * the Zarinpal driver talks to the real gateway.
 */
interface PaymentGateway
{
    /** URL the customer is sent to in order to pay. */
    public function redirectUrl(Payment $payment): string;

    /**
     * Inspect the gateway callback for the given payment.
     *
     * @return array{success: bool, reference: ?string, card_pan: ?string, raw: array}
     */
    public function verify(Payment $payment, Request $request): array;
}
