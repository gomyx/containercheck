<?php
declare(strict_types=1);
namespace ContainerCheck;

final class ContainerCode
{
    /** Letter values from ISO 6346 (multiples of 11 are skipped). */
    private static function letterValue(string $c): int
    {
        $v = 10;
        foreach (range('A', 'Z') as $l) {
            if ($v % 11 === 0) { $v++; }
            if ($l === $c) { return $v; }
            $v++;
        }
        throw new \InvalidArgumentException("not a letter: $c");
    }

    public static function checkDigit(string $first10): int
    {
        $s = strtoupper($first10);
        if (!preg_match('/^[A-Z]{3}[UJZR][0-9]{6}$/', $s)) {
            throw new \InvalidArgumentException('expected 3 owner letters, a category letter (U, J, Z or R) and 6 digits');
        }
        $sum = 0;
        for ($i = 0; $i < 10; $i++) {
            $ch = $s[$i];
            $val = ctype_digit($ch) ? (int) $ch : self::letterValue($ch);
            $sum += $val * (2 ** $i);
        }
        return ($sum % 11) % 10;
    }

    public static function isValid(string $code): bool
    {
        $s = strtoupper(preg_replace('/[\s-]/', '', $code) ?? '');
        if (!preg_match('/^[A-Z]{3}[UJZR][0-9]{7}$/', $s)) { return false; }
        return self::checkDigit(substr($s, 0, 10)) === (int) $s[10];
    }
}
