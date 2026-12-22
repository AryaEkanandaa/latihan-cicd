<?php

namespace App\Services;

class KalkulatorBmi
{
    public static function hitung(float $beratKg, float $tinggiCm): float
    {
        $tinggiMeter = $tinggiCm / 100;

        return round($beratKg / ($tinggiMeter ** 2), 2);
    }

    public static function kategori(float $bmi): string
    {
        return match (true) {
            $bmi < 18.5 => 'Kurus',
            $bmi < 25 => 'Normal',
            default => 'Gemuk',
        };
    }
}