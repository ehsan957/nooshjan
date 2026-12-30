<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * Platform-wide settings editable by administrators (/admin/settings).
 * Values are stored in the `settings` table and fall back to config/nooshjan.php.
 */
class Settings
{
    private const CACHE_KEY = 'platform.settings.v1';

    /** @return array<string, mixed> */
    public static function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $stored = Setting::query()->get()->mapWithKeys(fn (Setting $s) => [$s->key => $s->value])->all();

            return array_merge(config('nooshjan.default_settings'), $stored);
        });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::all();

        if (array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== '') {
            return $all[$key];
        }

        return $default ?? config("nooshjan.default_settings.$key");
    }

    public static function int(string $key, int $default = 0): int
    {
        return (int) self::get($key, $default);
    }

    public static function bool(string $key, bool $default = false): bool
    {
        $value = self::get($key, $default);

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    public static function set(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
        self::flush();
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** @return string[] */
    public static function enabledPaymentMethods(): array
    {
        $methods = self::get('payment_methods', ['cash']);

        return array_values(array_intersect(['cash', 'wallet', 'online'], (array) $methods));
    }

    /** @return string[] */
    public static function enabledDeliveryModes(): array
    {
        $modes = self::get('delivery_modes', ['pickup', 'courier']);

        return array_values(array_intersect(['pickup', 'courier'], (array) $modes));
    }
}
