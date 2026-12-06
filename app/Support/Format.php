<?php

namespace App\Support;

use Carbon\Carbon;

class Format
{
    public static function date(?Carbon $d, bool $withYear = true): string
    {
        if (!$d) return '—';
        return $d->locale('ru')->isoFormat($withYear ? 'D MMMM YYYY' : 'D MMMM');
    }

    public static function datetime(?Carbon $d): string
    {
        if (!$d) return '—';
        return $d->locale('ru')->isoFormat('D MMMM YYYY, HH:mm');
    }

    public static function time(?Carbon $d): string
    {
        return $d ? $d->format('H:i') : '—';
    }

    public static function money(int|float|null $amount, bool $withCurrency = true): string
    {
        if ($amount === null) return '—';
        $s = number_format((float) $amount, 0, ',', ' ');
        return $withCurrency ? $s . ' ₽' : $s;
    }

    public static function phone(?string $phone): string
    {
        if (!$phone) return '—';
        $d = preg_replace('/\D/', '', $phone);
        if (strlen($d) === 11) {
            return sprintf('+%s %s %s-%s-%s',
                $d[0],
                substr($d, 1, 3),
                substr($d, 4, 3),
                substr($d, 7, 2),
                substr($d, 9, 2),
            );
        }
        return $phone;
    }

    public static function shortNumber(int|float $n): string
    {
        if ($n >= 1_000_000) return rtrim(rtrim(number_format($n / 1_000_000, 1, ',', ' '), '0'), ',') . ' млн';
        if ($n >= 1_000)     return rtrim(rtrim(number_format($n / 1_000, 1, ',', ' '), '0'), ',') . ' тыс.';
        return (string) $n;
    }

    public static function delta(?float $delta): string
    {
        if ($delta === null) return '';
        return ($delta >= 0 ? '+' : '−') . abs($delta) . '%';
    }
}