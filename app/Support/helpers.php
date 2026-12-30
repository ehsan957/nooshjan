<?php

use App\Services\Settings;
use App\Support\Jalali;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Storage;

if (! function_exists('en_digits')) {
    /**
     * Convert Persian/Arabic-Indic digits to ASCII digits.
     */
    function en_digits(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return strtr($value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '٫' => '.', '٬' => ',',
        ]);
    }
}

if (! function_exists('fa_digits')) {
    /**
     * Convert ASCII digits to Persian digits.
     */
    function fa_digits(int|float|string|null $value): string
    {
        $value = (string) ($value ?? '');

        return strtr($value, [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
        ]);
    }
}

if (! function_exists('fa_num')) {
    /**
     * Format a number with thousands separators in Persian digits.
     */
    function fa_num(int|float|null $value, int $decimals = 0): string
    {
        $value = $value ?? 0;
        $formatted = number_format((float) $value, $decimals, '.', ',');

        // Persian thousands separator (thousands separator "٬" U+066C)
        return fa_digits(str_replace(',', '٬', $formatted));
    }
}

if (! function_exists('fa_price')) {
    /**
     * Format an amount (in Tomans) as "۲۵۰٬۰۰۰ تومان".
     */
    function fa_price(int|float|null $value, bool $withUnit = true): string
    {
        $text = fa_num($value);

        return $withUnit ? $text.' تومان' : $text;
    }
}

if (! function_exists('normalize_mobile')) {
    /**
     * Normalize an Iranian mobile number to the 09xxxxxxxxx form.
     */
    function normalize_mobile(?string $value): ?string
    {
        $value = trim(en_digits($value) ?? '');
        $value = preg_replace('/[\s\-()]/', '', $value);

        if (str_starts_with($value, '+98')) {
            $value = '0'.substr($value, 3);
        } elseif (str_starts_with($value, '98') && strlen($value) === 12) {
            $value = '0'.substr($value, 2);
        } elseif (str_starts_with($value, '9') && strlen($value) === 10) {
            $value = '0'.$value;
        }

        return $value;
    }
}

if (! function_exists('to_date')) {
    function to_date(CarbonInterface|DateTimeInterface|string|null $value): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Carbon::parse($value)->timezone(config('app.timezone'));
    }
}

if (! function_exists('fa_date')) {
    /**
     * Jalali date "۱۴۰۵/۱۰/۰۹".
     */
    function fa_date(CarbonInterface|DateTimeInterface|string|null $value, bool $withWeekday = false): string
    {
        $date = to_date($value);
        if (! $date) {
            return '';
        }

        $j = Jalali::fromDateTime($date);
        $text = fa_digits(sprintf('%04d/%02d/%02d', $j['jy'], $j['jm'], $j['jd']));

        return $withWeekday ? Jalali::dayName($date).', '.$text : $text;
    }
}

if (! function_exists('fa_time')) {
    function fa_time(CarbonInterface|DateTimeInterface|string|null $value): string
    {
        $date = to_date($value);

        return $date ? fa_digits($date->format('H:i')) : '';
    }
}

if (! function_exists('fa_datetime')) {
    function fa_datetime(CarbonInterface|DateTimeInterface|string|null $value): string
    {
        $date = to_date($value);
        if (! $date) {
            return '';
        }

        return fa_date($date).' – '.fa_time($date);
    }
}

if (! function_exists('fa_relative')) {
    /**
     * "۳ ساعت پیش" – relies on Carbon's fa translations.
     */
    function fa_relative(CarbonInterface|DateTimeInterface|string|null $value): string
    {
        $date = to_date($value);
        if (! $date) {
            return '';
        }

        return fa_digits($date->diffForHumans());
    }
}

if (! function_exists('fa_duration')) {
    /**
     * Human readable duration in Persian minutes/hours.
     */
    function fa_duration(int $minutes): string
    {
        if ($minutes < 60) {
            return fa_num($minutes).' دقیقه';
        }

        $h = intdiv($minutes, 60);
        $m = $minutes % 60;

        return fa_num($h).' ساعت'.($m ? ' و '.fa_num($m).' دقیقه' : '');
    }
}

if (! function_exists('fa_weekday_short')) {
    function fa_weekday_short(CarbonInterface $date): string
    {
        return Jalali::dayName($date, true);
    }
}

if (! function_exists('jalali_today_label')) {
    /**
     * "امروز", "فردا", "پس‌فردا" or "شنبه ۱۴۰۵/۱۰/۱۱".
     */
    function jalali_day_label(CarbonInterface $date): string
    {
        $today = today();
        $diff = $today->diffInDays($date->copy()->startOfDay(), false);

        return match ($diff) {
            0 => 'امروز ('.fa_date($date, true).')',
            1 => 'فردا ('.fa_date($date, true).')',
            2 => 'پس‌فردا ('.fa_date($date, true).')',
            default => fa_date($date, true),
        };
    }
}

if (! function_exists('status_color')) {
    /**
     * Tailwind classes for an order status badge.
     */
    function status_color(string $status): string
    {
        return match ($status) {
            'pending', 'pending_review' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'accepted', 'preparing', 'on_the_way' => 'bg-sky-50 text-sky-700 ring-sky-200',
            'ready' => 'bg-violet-50 text-violet-700 ring-violet-200',
            'delivered', 'completed', 'approved', 'paid', 'active', 'resolved', 'answered' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'cancelled', 'rejected', 'suspended', 'failed', 'dismissed' => 'bg-rose-50 text-rose-700 ring-rose-200',
            default => 'bg-sand-100 text-ink-700 ring-sand-200',
        };
    }
}

if (! function_exists('payment_method_label')) {
    function payment_method_label(?string $method): string
    {
        return config("nooshjan.payment_methods.$method.short", $method ?? '—');
    }
}

if (! function_exists('delivery_mode_label')) {
    function delivery_mode_label(?string $mode): string
    {
        return config("nooshjan.delivery_modes.$mode.label", $mode ?? '—');
    }
}

if (! function_exists('slug_fa')) {
    /**
     * URL-safe slug: keeps Persian letters, replaces spaces with dashes.
     */
    function slug_fa(string $title): string
    {
        $title = trim(preg_replace('/[\x{200c}\x{200f}\x{200e}]+/u', ' ', $title));
        $title = preg_replace('/[^\p{L}\p{N}\s\-_]/u', '', $title);
        $title = preg_replace('/[\s\-_]+/u', '-', $title);

        return trim($title, '-') ?: 'item';
    }
}

if (! function_exists('mask_mobile')) {
    function mask_mobile(?string $mobile): string
    {
        if (! $mobile || strlen($mobile) !== 11) {
            return $mobile ?? '';
        }

        return fa_digits(substr($mobile, 0, 4).'****'.substr($mobile, 8));
    }
}

if (! function_exists('media_url')) {
    /**
     * Public URL for a stored file (public disk) with a graceful fallback.
     */
    function media_url(?string $path, string $fallback = 'images/placeholder.svg'): string
    {
        if ($path) {
            return Storage::disk('public')->url($path);
        }

        return asset($fallback);
    }
}

if (! function_exists('fa_sheba')) {
    function fa_sheba(?string $sheba): string
    {
        return $sheba ? fa_digits($sheba) : '—';
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Settings::get($key, $default);
    }
}
