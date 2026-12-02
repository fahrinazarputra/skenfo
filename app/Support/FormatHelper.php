<?php

namespace App\Support;

use Carbon\CarbonInterface;

class FormatHelper
{
    /**
     * Format date as "08 Des 2026".
     */
    public static function shortDate(?CarbonInterface $date): string
    {
        if (! $date) {
            return '—';
        }

        return $date->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y');
    }

    /**
     * Format date time as "08 Des 2026, 23:59 WIB".
     */
    public static function dateTime(?CarbonInterface $date, bool $withWib = true): string
    {
        if (! $date) {
            return '—';
        }

        $formatted = $date->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i');

        return $withWib ? $formatted.' WIB' : $formatted;
    }

    /**
     * Format full day & date as "Rabu, 2 Desember 2026".
     */
    public static function fullDate(?CarbonInterface $date): string
    {
        if (! $date) {
            return '—';
        }

        return $date->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y');
    }
}
