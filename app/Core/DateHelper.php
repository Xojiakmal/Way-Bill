<?php

namespace App\Core;

/**
 * Sanalar: formada dd-mm-yyyy, bazada Y-m-d.
 */
class DateHelper
{
    /** dd-mm-yyyy (yoki Y-m-d) ni Y-m-d ga o'tkazadi. Noto'g'ri yoki bo'sh sana uchun null. */
    public static function parse(?string $value): ?string
    {
        $clean = str_replace(['.', '/'], '-', trim((string)$value));

        if (preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})$/', $clean, $m)) {
            [$day, $month, $year] = [(int)$m[1], (int)$m[2], (int)$m[3]];
        } elseif (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $clean, $m)) {
            [$year, $month, $day] = [(int)$m[1], (int)$m[2], (int)$m[3]];
        } else {
            return null;
        }

        if ($year < 1900 || !checkdate($month, $day, $year)) {
            return null;
        }

        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }

    /** Bazadagi sanani ekranda ko'rsatish uchun. Tushunarsiz qiymat o'zgarishsiz qaytadi. */
    public static function display(?string $value, string $empty = ''): string
    {
        if ($value === null || trim($value) === '') {
            return $empty;
        }
        $parsed = self::parse(substr($value, 0, 10));
        return $parsed ? implode('-', array_reverse(explode('-', $parsed))) : $value;
    }
}
