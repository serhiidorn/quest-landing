<?php

declare(strict_types=1);

namespace Archive;

final class Phone
{
    /** Brings a number to the +380… form. Numbers of other countries need a plus sign. */
    public static function normalize(string $input): ?string
    {
        if (preg_match('/^[\d\s()+.-]+$/', $input) !== 1) {
            return null;
        }
        $digits = (string) preg_replace('/\D/', '', $input);

        return match (true) {
            preg_match('/^0\d{9}$/', $digits) === 1 => "+38{$digits}",
            str_starts_with($digits, '380') => strlen($digits) === 12 ? "+{$digits}" : null,
            str_starts_with(trim($input), '+') && preg_match('/^[1-9]\d{9,14}$/', $digits) === 1 => "+{$digits}",
            default => null,
        };
    }
}
