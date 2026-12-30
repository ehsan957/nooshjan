<?php

namespace App\Support;

use Carbon\Carbon;
use DateTimeInterface;

/**
 * Dependency-free Jalali (Solar Hijri) calendar conversion.
 * Algorithm: the well-known "jalaali-js" arithmetic (valid for the standard 33-year leap cycle).
 */
final class Jalali
{
    public const MONTHS = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];

    public const DAYS = ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'];

    public const DAYS_SHORT = ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'];

    private const BREAKS = [-61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210, 1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178];

    /** @return array{jy:int, jm:int, jd:int} */
    public static function fromDateTime(DateTimeInterface $date): array
    {
        return self::fromGregorian((int) $date->format('Y'), (int) $date->format('m'), (int) $date->format('d'));
    }

    /** @return array{jy:int, jm:int, jd:int} */
    public static function fromGregorian(int $gy, int $gm, int $gd): array
    {
        return self::d2j(self::g2d($gy, $gm, $gd));
    }

    /** @return array{gy:int, gm:int, gd:int} */
    public static function toGregorian(int $jy, int $jm, int $jd): array
    {
        return self::d2g(self::j2d($jy, $jm, $jd));
    }

    public static function toCarbon(int $jy, int $jm, int $jd): Carbon
    {
        $g = self::toGregorian($jy, $jm, $jd);

        return Carbon::createFromDate($g['gy'], $g['gm'], $g['gd'], config('app.timezone'));
    }

    public static function monthName(int $jm): string
    {
        return self::MONTHS[max(0, min(11, $jm - 1))];
    }

    /** Jalali weekday index: 0 = Saturday … 6 = Friday. */
    public static function dayIndex(DateTimeInterface $date): int
    {
        return ((int) $date->format('w') + 1) % 7;
    }

    public static function dayName(DateTimeInterface $date, bool $short = false): string
    {
        $i = self::dayIndex($date);

        return $short ? self::DAYS_SHORT[$i] : self::DAYS[$i];
    }

    public static function isLeap(int $jy): bool
    {
        return self::jalCal($jy)['leap'] === 0;
    }

    public static function daysInMonth(int $jy, int $jm): int
    {
        if ($jm <= 6) {
            return 31;
        }
        if ($jm <= 11) {
            return 30;
        }

        return self::isLeap($jy) ? 30 : 29;
    }

    public static function monthLength(int $jy, int $jm): int
    {
        return self::daysInMonth($jy, $jm);
    }

    public static function format(DateTimeInterface $date, string $pattern = 'Y/m/d'): string
    {
        $j = self::fromDateTime($date);
        $map = [
            'Y' => (string) $j['jy'],
            'y' => substr((string) $j['jy'], -2),
            'm' => sprintf('%02d', $j['jm']),
            'n' => (string) $j['jm'],
            'd' => sprintf('%02d', $j['jd']),
            'j' => (string) $j['jd'],
            'F' => self::monthName($j['jm']),
            'l' => self::dayName($date),
            'D' => self::dayName($date, true),
        ];

        $out = '';
        $len = strlen($pattern);
        for ($i = 0; $i < $len; $i++) {
            $ch = $pattern[$i];
            if ($ch === '\\' && $i + 1 < $len) {
                $out .= $pattern[++$i];
            } elseif (isset($map[$ch])) {
                $out .= $map[$ch];
            } else {
                $out .= $ch;
            }
        }

        return fa_digits($out);
    }

    /** @return array{leap:int, gy:int, march:int} */
    private static function jalCal(int $jy): array
    {
        $breaks = self::BREAKS;
        $bl = count($breaks);
        $gy = $jy + 621;
        $leapJ = -14;
        $jp = $breaks[0];
        $jump = 0;

        for ($i = 1; $i < $bl; $i++) {
            $jm = $breaks[$i];
            $jump = $jm - $jp;
            if ($jy < $jm) {
                break;
            }
            $leapJ += intdiv($jump, 33) * 8 + intdiv($jump % 33, 4);
            $jp = $jm;
        }

        $n = $jy - $jp;
        $leapJ += intdiv($n, 33) * 8 + intdiv($n % 33 + 3, 4);
        if ($jump % 33 === 4 && $jump - $n === 4) {
            $leapJ++;
        }

        $leapG = intdiv($gy, 4) - intdiv((intdiv($gy, 100) + 1) * 3, 4) - 150;
        $march = 20 + $leapJ - $leapG;
        if ($jump - $n < 6) {
            $n = $n - $jump + intdiv($jump + 4, 33) * 33;
        }
        $leap = (($n + 1) % 33 - 1) % 4;
        if ($leap === -1) {
            $leap = 4;
        }

        return ['leap' => $leap, 'gy' => $gy, 'march' => $march];
    }

    private static function j2d(int $jy, int $jm, int $jd): int
    {
        $r = self::jalCal($jy);

        return self::g2d($r['gy'], 3, $r['march']) + ($jm - 1) * 31 - intdiv($jm, 7) * ($jm - 7) + $jd - 1;
    }

    /** @return array{jy:int, jm:int, jd:int} */
    private static function d2j(int $jdn): array
    {
        $gy = self::d2g($jdn)['gy'];
        $jy = $gy - 621;
        $r = self::jalCal($jy);
        $jdn1f = self::g2d($gy, 3, $r['march']);
        $k = $jdn - $jdn1f;

        if ($k >= 0) {
            if ($k <= 185) {
                return ['jy' => $jy, 'jm' => 1 + intdiv($k, 31), 'jd' => $k % 31 + 1];
            }
            $k -= 186;
        } else {
            $jy--;
            $k += 179;
            if ($r['leap'] === 1) {
                $k++;
            }
        }

        return ['jy' => $jy, 'jm' => 7 + intdiv($k, 30), 'jd' => $k % 30 + 1];
    }

    private static function g2d(int $gy, int $gm, int $gd): int
    {
        $d = intdiv(($gy + intdiv($gm - 8, 6) + 100100) * 1461, 4)
            + intdiv(153 * (($gm + 9) % 12) + 2, 5)
            + $gd - 34840408;

        return $d - intdiv(intdiv($gy + 100100 + intdiv($gm - 8, 6), 100) * 3, 4) + 752;
    }

    /** @return array{gy:int, gm:int, gd:int} */
    private static function d2g(int $jdn): array
    {
        $j = 4 * $jdn + 139361631;
        $j += intdiv(intdiv(4 * $jdn + 183187720, 146097) * 3, 4) * 4 - 3908;
        $i = intdiv($j % 1461, 4) * 5 + 308;

        return [
            'gd' => intdiv($i % 153, 5) + 1,
            'gm' => intdiv($i, 153) % 12 + 1,
            'gy' => intdiv($j, 1461) - 100100 + intdiv(8 - (intdiv($i, 153) % 12 + 1), 6),
        ];
    }
}
