<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\AppNotification;

/**
 * One entry point for user-facing notifications: in-app (database) + optional SMS.
 */
class Notifier
{
    public static function send(?User $user, string $title, string $body, ?string $url = null, string $icon = 'bell', ?string $sms = null, string $prefKey = 'order_updates'): void
    {
        if (! $user) {
            return;
        }

        if ($user->notificationPref($prefKey, true)) {
            $user->notify(new AppNotification($title, $body, $url, $icon));
        }

        if ($sms && $user->mobile) {
            SmsService::send($user->mobile, $sms);
        }
    }
}
