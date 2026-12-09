<?php

namespace App\Support\Security;

/**
 * Where the admin sign-in lives. Normally /admin/login; when the Security tab has a secret address
 * the form is served there instead, /admin/login answers "not found", and anyone not signed in who
 * opens /admin/... also gets "not found", so the address is not given away.
 */
class LoginAddress
{
    public static function path(): ?string
    {
        return app(SecuritySettings::class)->loginPath();
    }

    public static function isCustom(): bool
    {
        return self::path() !== null;
    }

    /** Whether the first part of a public address is the secret sign-in address. */
    public static function matches(string $slug): bool
    {
        $path = self::path();

        return $path !== null && hash_equals($path, $slug);
    }

    public static function url(): string
    {
        return self::isCustom() ? url('/'.self::path()) : route('admin.login');
    }
}
