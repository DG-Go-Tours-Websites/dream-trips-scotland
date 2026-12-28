<?php

namespace App\Support\Security;

use App\Models\Setting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/**
 * The admin Security tab's settings, with their defaults. Read fresh from the database each time
 * (a few small rows), so a change applies to the very next request.
 */
class SecuritySettings
{
    public const DEFAULTS = [
        'security_max_failures' => 10,
        'security_window_minutes' => 15,
        'security_block_minutes' => 60,
        'threat_min_score' => 75,
        'security_idle_minutes' => 30,
    ];

    /** Seconds before the end that the "stay signed in?" warning appears. */
    public const IDLE_WARNING_SECONDS = 60;

    public const IDLE_MIN_MINUTES = 5;

    private function value(string $key): ?string
    {
        $value = Setting::find($key)?->value;

        return filled($value) ? $value : null;
    }

    private function number(string $key): int
    {
        return max(1, (int) ($this->value($key) ?? self::DEFAULTS[$key]));
    }

    /** Failed sign-ins from one address, within the window, before it is blocked. */
    public function maxFailures(): int
    {
        return $this->number('security_max_failures');
    }

    public function windowMinutes(): int
    {
        return $this->number('security_window_minutes');
    }

    public function blockMinutes(): int
    {
        return $this->number('security_block_minutes');
    }

    /** Longest allowed: the session itself ends after this many minutes (SESSION_LIFETIME), so a longer setting could never apply. */
    public function idleMaxMinutes(): int
    {
        return max(self::IDLE_MIN_MINUTES, (int) config('session.lifetime'));
    }

    /** Minutes without activity before an admin is signed out. */
    public function idleMinutes(): int
    {
        $minutes = (int) ($this->value('security_idle_minutes') ?? self::DEFAULTS['security_idle_minutes']);

        return min($this->idleMaxMinutes(), max(self::IDLE_MIN_MINUTES, $minutes));
    }

    public function idleSeconds(): int
    {
        return $this->idleMinutes() * 60;
    }

    /** Who is emailed about repeated failures: the Security tab's address, else the enquiry notification addresses. */
    public function alertEmails(): array
    {
        $raw = $this->value('security_alert_email') ?? $this->value('notification_emails') ?? '';

        return array_values(array_filter(preg_split('/[\s,;]+/', $raw, -1, PREG_SPLIT_NO_EMPTY), fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL)));
    }

    /** Addresses (or ranges such as 203.0.113.0/24) that are never blocked. */
    public function allowlist(): array
    {
        return array_values(preg_split('/[\s,;]+/', $this->value('security_allowlist') ?? '', -1, PREG_SPLIT_NO_EMPTY));
    }

    /** The secret sign-in address, without slashes; null while the normal /admin/login is used. */
    public function loginPath(): ?string
    {
        return $this->value('admin_login_path');
    }

    public function requireTwoFactor(): bool
    {
        return $this->value('security_require_2fa') === '1';
    }

    public function threatEnabled(): bool
    {
        return $this->value('threat_enabled') === '1' && $this->threatKey() !== null;
    }

    public function threatKey(): ?string
    {
        $stored = $this->value('threat_api_key');
        if ($stored === null) {
            return null;
        }

        try {
            return Crypt::decryptString($stored);
        } catch (DecryptException) {
            return null;
        }
    }

    public function threatMinScore(): int
    {
        return min(100, $this->number('threat_min_score'));
    }

    /** Whether addresses we block are also reported to the threat network. */
    public function threatReport(): bool
    {
        return $this->threatEnabled() && $this->value('threat_report') === '1';
    }
}
