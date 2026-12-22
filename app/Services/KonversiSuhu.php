<?php

namespace App\Services;

use InvalidArgumentException;

class KonversiSuhu
{
    public const ARAH = ['c_ke_f', 'f_ke_c', 'c_ke_k'];

    public static function hitung(float $nilai, string $arah): float
    {
        $hasil = match ($arah) {
            'c_ke_f' => $nilai * 9 / 5 + 32,
            'f_ke_c' => ($nilai - 32) * 5 / 9,
            'c_ke_k' => $nilai + 273.15,
            default => throw new InvalidArgumentException("Arah tidak dikenal: {$arah}"),
        };

        return round($hasil, 2);
    }
}