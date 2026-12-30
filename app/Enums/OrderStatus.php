<?php

namespace App\Enums;

/**
 * Order lifecycle. Transitions are enforced in App\Services\OrderStateMachine.
 */
enum OrderStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Preparing = 'preparing';
    case Ready = 'ready';
    case OnTheWay = 'on_the_way';
    case Delivered = 'delivered';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'در انتظار تأیید آشپز',
            self::Accepted => 'تأیید شد',
            self::Preparing => 'در حال آماده‌سازی',
            self::Ready => 'آمادهٔ تحویل',
            self::OnTheWay => 'در مسیر ارسال',
            self::Delivered => 'تحویل شد',
            self::Completed => 'تکمیل شد',
            self::Cancelled => 'لغو شد',
            self::Rejected => 'رد شد',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Pending => 'در انتظار تأیید',
            self::Accepted => 'تأیید آشپز',
            self::Preparing => 'در حال آماده‌سازی',
            self::Ready => 'آمادهٔ تحویل',
            self::OnTheWay => 'در مسیر',
            self::Delivered => 'تحویل شد',
            self::Completed => 'تکمیل شد',
            self::Cancelled => 'لغو شده',
            self::Rejected => 'رد شده',
        };
    }

    /** Steps shown to the customer on the tracking page. */
    public function step(): int
    {
        return match ($this) {
            self::Pending => 0,
            self::Accepted => 1,
            self::Preparing => 2,
            self::Ready => 3,
            self::OnTheWay => 4,
            self::Delivered, self::Completed => 5,
            self::Cancelled, self::Rejected => 0,
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Completed, self::Cancelled, self::Rejected]);
    }

    public function isCancelled(): bool
    {
        return in_array($this, [self::Cancelled, self::Rejected]);
    }

    public function isPaidOrCollected(): bool
    {
        return in_array($this, [self::Delivered, self::Completed]);
    }

    public function canTransitionTo(self $to): bool
    {
        return in_array($to, match ($this) {
            self::Pending => [self::Accepted, self::Rejected, self::Cancelled],
            self::Accepted => [self::Preparing, self::Ready, self::Cancelled],
            self::Preparing => [self::Ready, self::Cancelled],
            self::Ready => [self::OnTheWay, self::Completed, self::Delivered, self::Cancelled],
            self::OnTheWay => [self::Delivered, self::Cancelled],
            self::Delivered => [self::Completed],
            self::Completed, self::Cancelled, self::Rejected => [],
        }, true);
    }

    /** @return self[] */
    public static function active(): array
    {
        return [self::Pending, self::Accepted, self::Preparing, self::Ready, self::OnTheWay];
    }

    /** @return self[] */
    public static function successful(): array
    {
        return [self::Delivered, self::Completed];
    }

    /** @return self[] */
    public static function values(): array
    {
        return array_map(fn (self $s) => $s->value, self::cases());
    }
}
