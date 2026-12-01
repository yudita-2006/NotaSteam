<?php

namespace App\Support;

final class Rupiah
{
    public static function format($value): string
    {
        return 'Rp ' . number_format((int) $value, 0, ',', '.');
    }
}
