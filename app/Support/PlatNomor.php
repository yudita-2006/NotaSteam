<?php

namespace App\Support;

final class PlatNomor
{
    /**
     * Menghapus semua karakter selain huruf dan angka.
     */
    public static function compact(?string $value): string
    {
        return preg_replace('/[^A-Z0-9]/', '', strtoupper(trim((string) $value))) ?? '';
    }

    /**
     * Menyeragamkan plat nomor agar pengecekan duplikat konsisten.
     * Contoh: "b1234xyz" menjadi "B 1234 XYZ".
     */
    public static function normalize(?string $value): string
    {
        $compact = self::compact($value);

        if (preg_match('/^([A-Z]{1,2})(\d{1,4})([A-Z]{0,3})$/', $compact, $matches)) {
            $parts = [$matches[1], $matches[2]];

            if ($matches[3] !== '') {
                $parts[] = $matches[3];
            }

            return implode(' ', $parts);
        }

        return $compact;
    }
}
