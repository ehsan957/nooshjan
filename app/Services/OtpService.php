<?php

namespace App\Services;

use App\Models\OtpCode;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OtpService
{
    public const PURPOSE_REGISTER = 'register';

    public const PURPOSE_LOGIN = 'login';

    public const PURPOSE_RESET = 'reset';

    /** Seconds a user must wait before requesting another code. */
    public const RESEND_AFTER = 60;

    /** Seconds before a code expires. */
    public const TTL = 300;

    /**
     * Create and dispatch a new one-time code for the mobile number.
     *
     * @throws ValidationException when the user asks for a code too often
     */
    public function send(string $mobile, string $purpose): OtpCode
    {
        $mobile = normalize_mobile($mobile);

        $last = OtpCode::query()->where('mobile', $mobile)->where('purpose', $purpose)->latest('id')->first();
        if ($last && $last->created_at->diffInSeconds(now()) < self::RESEND_AFTER && ! $last->used_at) {
            $wait = self::RESEND_AFTER - $last->created_at->diffInSeconds(now());

            throw ValidationException::withMessages([
                'mobile' => "برای دریافت کد جدید {$wait} ثانیه صبر کنید.",
            ]);
        }

        $code = str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);

        $otp = OtpCode::query()->create([
            'mobile' => $mobile,
            'code' => $code,
            'purpose' => $purpose,
            'expires_at' => Carbon::now()->addSeconds(self::TTL),
        ]);

        SmsService::send($mobile, "نوش‌جان\nکد ورود شما: {$code}\nاین کد را در اختیار دیگران قرار ندهید.");

        return $otp;
    }

    /**
     * Verify (and consume) a code. Throws a validation error when it is wrong or expired.
     *
     * @throws ValidationException
     */
    public function verify(string $mobile, string $code, string $purpose): void
    {
        $mobile = normalize_mobile($mobile);
        $code = trim(en_digits($code) ?? '');

        $otp = OtpCode::query()
            ->where('mobile', $mobile)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $otp) {
            $this->fail('کد تأیید معتبر نیست. لطفاً کد جدیدی دریافت کنید.');
        }

        if ($otp->expires_at->isPast()) {
            $this->fail('کد تأیید منقضی شده است. لطفاً کد جدیدی دریافت کنید.');
        }

        if ($otp->attempts >= 5) {
            $this->fail('تعداد تلاش‌های اشتباه بیش از حد مجاز است. کد جدید دریافت کنید.');
        }

        if (! hash_equals((string) $otp->code, $code)) {
            DB::table('otp_codes')->where('id', $otp->id)->increment('attempts');
            $this->fail('کد وارد شده صحیح نیست.');
        }

        $otp->used_at = now();
        $otp->save();
    }

    /** @throws ValidationException */
    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['code' => $message]);
    }
}
