<?php

namespace App\Support\Security;

use App\Mail\LoginAlert;
use App\Models\BlockedIp;
use App\Models\LoginAttempt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\IpUtils;
use Throwable;

/**
 * Brute-force protection for the admin sign-in.
 *
 * Every try is logged. When one address fails too many times within the window it is blocked for a
 * while, the alert address is emailed, and (if switched on) the address is reported to the shared
 * threat network. Addresses the threat network already lists are refused as well. Addresses on the
 * allowlist are never blocked, so staff cannot lock themselves out from the office.
 */
class LoginGuard
{
    public function __construct(private SecuritySettings $settings, private ThreatNetwork $network) {}

    public function isAllowlisted(string $ip): bool
    {
        $list = $this->settings->allowlist();

        return $list !== [] && IpUtils::checkIp($ip, $list);
    }

    /**
     * Whether this address may use the sign-in at all right now.
     *
     * @param  bool  $askNetwork  look the address up in the threat network too (only when someone submits something)
     */
    public function isBlocked(string $ip, bool $askNetwork = false): bool
    {
        if ($this->isAllowlisted($ip)) {
            return false;
        }

        if (BlockedIp::where('ip', $ip)->active()->exists()) {
            return true;
        }

        if ($askNetwork && $this->network->isListed($ip)) {
            BlockedIp::updateOrCreate(['ip' => $ip], [
                'source' => 'network', 'reason' => 'Listed by the shared threat network',
                'blocked_until' => now()->addMinutes($this->settings->blockMinutes()),
            ]);

            return true;
        }

        return false;
    }

    public function succeeded(string $ip, ?string $email, string $method): void
    {
        $this->log($ip, $email, $method, true);
    }

    /** Record a failed try and block the address once it has failed too often. */
    public function failed(string $ip, ?string $email, string $method): void
    {
        $this->log($ip, $email, $method, false);

        if ($this->isAllowlisted($ip) || BlockedIp::where('ip', $ip)->active()->exists()) {
            return;
        }

        $recent = LoginAttempt::where('ip', $ip)->where('successful', false)
            ->where('created_at', '>=', now()->subMinutes($this->settings->windowMinutes()));
        $attempts = (clone $recent)->count();

        if ($attempts >= $this->settings->maxFailures()) {
            $this->block($ip, $attempts, (clone $recent)->whereNotNull('email')->distinct()->pluck('email')->take(10)->all());
        }
    }

    private function block(string $ip, int $attempts, array $emails): void
    {
        $until = now()->addMinutes($this->settings->blockMinutes());
        BlockedIp::updateOrCreate(['ip' => $ip], [
            'source' => 'local', 'attempts' => $attempts, 'blocked_until' => $until,
            'reason' => "{$attempts} failed sign-ins in {$this->settings->windowMinutes()} minutes",
        ]);

        $this->alert($ip, $attempts, $emails, $until);
        $this->network->report($ip);
    }

    private function alert(string $ip, int $attempts, array $emails, \DateTimeInterface $until): void
    {
        $to = $this->settings->alertEmails();
        if ($to === []) {
            return;
        }

        try {
            Mail::to($to)->send(new LoginAlert($ip, $attempts, $this->settings->windowMinutes(), $emails, $until, route('admin.security.edit')));
        } catch (Throwable $e) {
            // The block stands even when mail is not set up yet.
            Log::warning('Sign-in alert email not sent: '.$e->getMessage());
        }
    }

    private function log(string $ip, ?string $email, string $method, bool $ok): void
    {
        LoginAttempt::create([
            'ip' => $ip, 'email' => $email !== null ? mb_substr($email, 0, 190) : null, 'method' => $method, 'successful' => $ok,
            'user_agent' => mb_substr((string) request()->userAgent(), 0, 255) ?: null, 'created_at' => now(),
        ]);

        // Keep the log small.
        if (random_int(1, 50) === 1) {
            LoginAttempt::where('created_at', '<', now()->subDays(30))->delete();
        }
    }
}
