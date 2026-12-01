<?php

namespace App\Support;

/** Turns what a visitor typed into an E.164 number ("+18662176809"), or null if it cannot be one. */
class PhoneNumber
{
    public static function toE164(string $input, string $country): ?string
    {
        $input = trim($input);
        if (! preg_match('/^\+?[0-9\s().\-]+$/', $input)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $input);

        // A number typed with "+" already carries its country code.
        if (str_starts_with($input, '+')) {
            return preg_match('/^[1-9]\d{7,14}$/', $digits) ? "+{$digits}" : null;
        }

        return match ($country) {
            'US', 'CA' => preg_match('/^1?([2-9]\d{9})$/', $digits, $m) ? "+1{$m[1]}" : null,
            'AU' => preg_match('/^(?:61)?0?([1-9]\d{8})$/', $digits, $m) ? "+61{$m[1]}" : null,
            'VI' => preg_match('/^(?:1?340)?([2-9]\d{6})$/', $digits, $m) ? "+1340{$m[1]}" : null,
            default => null,
        };
    }
}
