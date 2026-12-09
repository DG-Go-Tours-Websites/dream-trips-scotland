<?php

namespace App\Support\Security;

use Illuminate\Validation\Rules\Password;

/** The one set of rules for admin passwords: the person's form, staff adding people, and admin:create. */
class PasswordPolicy
{
    public const HINT = 'At least 12 characters, with upper and lower case letters, a number and a symbol. Not a password that has appeared in a data breach, and not your name or email.';

    /**
     * @param  string|null  $email  the account's email (its first part may not be used in the password)
     * @param  string|null  $name  the account holder's name
     */
    public static function rules(?string $email = null, ?string $name = null): array
    {
        $password = Password::min(12)->max(128)->letters()->mixedCase()->numbers()->symbols();

        // The breach check asks haveibeenpwned.com about the first 5 characters of a hash, never the password.
        // Tests never reach out to the internet.
        if (! app()->runningUnitTests()) {
            $password->uncompromised(3);
        }

        return [$password, function (string $attribute, mixed $value, \Closure $fail) use ($email, $name) {
            $lower = mb_strtolower((string) $value);
            $local = mb_strtolower(strstr((string) $email, '@', true) ?: '');
            $words = array_filter(preg_split('/\s+/', mb_strtolower((string) $name)) ?: [], fn ($word) => mb_strlen($word) >= 4);

            foreach (array_filter([mb_strlen($local) >= 4 ? $local : null, ...$words]) as $part) {
                if (str_contains($lower, $part)) {
                    $fail('The password must not contain your name or email.');

                    return;
                }
            }
        }];
    }
}
