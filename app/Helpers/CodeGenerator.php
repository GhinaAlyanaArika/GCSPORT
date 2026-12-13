<?php

namespace App\Helpers;

class CodeGenerator
{
    /**
     * Generate a non-predictable, collision-resistant code with a mod-10 check digit.
     * Format: PREFIX-YY-XXXXXX-D (e.g. GCS-26-491827-3)
     */
    public static function generate(string $prefix = 'GCS'): string
    {
        $year = date('y');
        $random = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $base = $year . $random;
        $checkDigit = self::luhnDigit($base);

        return strtoupper($prefix) . '-' . $year . '-' . $random . '-' . $checkDigit;
    }

    public static function verify(string $code): bool
    {
        if (!preg_match('/^[A-Z]{3}-(\d{2})-(\d{6})-(\d)$/', strtoupper(trim($code)), $matches)) {
            return false;
        }

        $base = $matches[1] . $matches[2];
        $expected = self::luhnDigit($base);

        return (int) $matches[3] === $expected;
    }

    private static function luhnDigit(string $digits): int
    {
        $sum = 0;
        $length = strlen($digits);
        $alt = true;

        for ($i = $length - 1; $i >= 0; $i--) {
            $n = (int) $digits[$i];
            if ($alt) {
                $n *= 2;
                if ($n > 9) {
                    $n -= 9;
                }
            }
            $sum += $n;
            $alt = !$alt;
        }

        return (10 - ($sum % 10)) % 10;
    }
}
