<?php

namespace App\Services;

use App\Jobs\SendSms;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Queue (or send synchronously with the sync driver) an SMS message.
     */
    public static function send(string $mobile, string $text): void
    {
        $mobile = normalize_mobile($mobile);
        if (! $mobile) {
            return;
        }

        SendSms::dispatch($mobile, $text);
    }

    /** Called by the job. */
    public static function deliver(string $mobile, string $text): void
    {
        match (config('services.sms.driver')) {
            'kavenegar' => self::kavenegar($mobile, $text),
            default => Log::channel('sms')->info('SMS', ['to' => $mobile, 'body' => $text]),
        };
    }

    private static function kavenegar(string $mobile, string $text): void
    {
        $key = config('services.sms.kavenegar_key');
        $sender = config('services.sms.sender');
        if (! $key) {
            Log::channel('sms')->warning('Kavenegar API key missing; SMS logged instead.', ['to' => $mobile, 'body' => $text]);

            return;
        }

        try {
            $response = Http::asForm()->timeout(15)->post("https://api.kavenegar.com/v1/{$key}/sms/send.json", [
                'receptor' => $mobile,
                'message' => $text,
                'sender' => $sender,
            ]);
            if ($response->failed() || ($response->json('return.status') ?? 200) !== 200) {
                Log::channel('sms')->error('Kavenegar send failed', ['to' => $mobile, 'response' => $response->json()]);
            }
        } catch (\Throwable $e) {
            Log::channel('sms')->error('Kavenegar error: '.$e->getMessage(), ['to' => $mobile]);
        }
    }
}
