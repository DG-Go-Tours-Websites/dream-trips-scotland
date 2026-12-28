<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\BlockedIp;
use App\Models\LoginAttempt;
use App\Models\Page;
use App\Models\Setting;
use App\Support\Security\LoginAddress;
use App\Support\Security\SecuritySettings;
use App\Support\Security\ThreatNetwork;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\IpUtils;

/** The Security tab: protection against repeated failed sign-ins, the shared threat network, the sign-in address and who needs a second step. */
class SecurityController extends Controller
{
    public function edit(Request $request, SecuritySettings $settings): View
    {
        return view('admin.security', [
            'settings' => $settings,
            'blocked' => BlockedIp::active()->latest()->get(),
            'attempts' => LoginAttempt::latest('id')->limit(30)->get(),
            'hasKey' => $settings->threatKey() !== null,
            'myIp' => $request->ip(),
            'loginUrl' => LoginAddress::url(),
            'lastHour' => LoginAttempt::where('successful', false)->where('created_at', '>=', now()->subHour())->count(),
        ]);
    }

    public function update(Request $request, SecuritySettings $settings): RedirectResponse
    {
        $data = $request->validate([
            'security_max_failures' => ['required', 'integer', 'between:3,100'],
            'security_window_minutes' => ['required', 'integer', 'between:1,1440'],
            'security_block_minutes' => ['required', 'integer', 'between:1,10080'],
            'security_idle_minutes' => ['nullable', 'integer', 'between:'.SecuritySettings::IDLE_MIN_MINUTES.','.$settings->idleMaxMinutes()],
            'security_alert_email' => ['nullable', 'string', 'max:500', $this->emails()],
            'security_allowlist' => ['nullable', 'string', 'max:1000', $this->addresses()],
            'admin_login_path' => ['nullable', 'string', 'regex:/^[a-z0-9][a-z0-9-]{2,38}[a-z0-9]$/', $this->unusedAddress()],
            'security_require_2fa' => ['boolean'],
            'threat_enabled' => ['boolean'],
            'threat_api_key' => ['nullable', 'string', 'max:200'],
            'forget_threat_key' => ['boolean'],
            'threat_min_score' => ['required', 'integer', 'between:1,100'],
            'threat_report' => ['boolean'],
        ], ['admin_login_path.regex' => 'Use 4 to 40 lower case letters, numbers or hyphens, such as team-entrance-7.'], ['admin_login_path' => 'sign-in address', 'security_idle_minutes' => 'inactivity time']);

        $forget = $request->boolean('forget_threat_key');
        $hasKey = ! $forget && (filled($data['threat_api_key'] ?? null) || $settings->threatKey() !== null);

        if (($data['threat_enabled'] ?? false) && ! $hasKey) {
            return back()->withInput()->withErrors(['threat_api_key' => 'Enter your AbuseIPDB key to switch the threat network on.']);
        }
        if ($request->boolean('security_require_2fa') && ! $request->user()->hasStrongSignIn()) {
            return back()->withInput()->withErrors(['security_require_2fa' => 'Set up two-step sign-in or a passkey for yourself first (My account), or you would be locked out.']);
        }

        foreach (['security_max_failures', 'security_window_minutes', 'security_block_minutes', 'threat_min_score'] as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $data[$key]]);
        }
        Setting::updateOrCreate(['key' => 'security_idle_minutes'], ['value' => (string) ($data['security_idle_minutes'] ?? SecuritySettings::DEFAULTS['security_idle_minutes'])]);
        foreach (['security_alert_email', 'security_allowlist', 'admin_login_path'] as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => filled($data[$key] ?? null) ? trim($data[$key]) : null]);
        }
        foreach (['security_require_2fa', 'threat_enabled', 'threat_report'] as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => $request->boolean($key) ? '1' : '0']);
        }
        if ($forget) {
            Setting::destroy('threat_api_key');
        } elseif (filled($data['threat_api_key'] ?? null)) {
            Setting::updateOrCreate(['key' => 'threat_api_key'], ['value' => Crypt::encryptString(trim($data['threat_api_key']))]);
        }

        $status = 'Security settings saved.';
        if (filled($data['admin_login_path'] ?? null) && $data['admin_login_path'] !== $settings->loginPath()) {
            $status .= ' The sign-in address is now '.url('/'.$data['admin_login_path']).' - save it somewhere safe. /admin/login no longer works.';
        }

        return redirect()->route('admin.security.edit')->with('status', $status);
    }

    /** Ask the threat network about a safe test address, to show the key works. */
    public function testThreatNetwork(Request $request, ThreatNetwork $network): RedirectResponse
    {
        $key = trim((string) $request->input('threat_api_key')) ?: app(SecuritySettings::class)->threatKey();
        if (! $key) {
            return back()->with('error', 'Enter your AbuseIPDB key first.');
        }

        // 127.0.0.2 is AbuseIPDB's own test address: it always scores 100.
        $score = $network->score('127.0.0.2', $key);

        return $score === null
            ? back()->with('error', 'The threat network did not accept the key (or could not be reached). Check the key and try again.')
            : back()->with('status', "The threat network answered: the key works (its test address scored {$score}/100).");
    }

    public function block(Request $request): RedirectResponse
    {
        $data = $request->validate(['ip' => ['required', 'ip'], 'reason' => ['nullable', 'string', 'max:190']]);
        if ($data['ip'] === $request->ip()) {
            return back()->with('error', 'That is your own address. Blocking it would lock you out.');
        }

        BlockedIp::updateOrCreate(['ip' => $data['ip']], ['source' => 'manual', 'reason' => $data['reason'] ?? null, 'blocked_until' => null]);

        return back()->with('status', "{$data['ip']} is blocked until you remove it.");
    }

    public function unblock(BlockedIp $blockedIp): RedirectResponse
    {
        $blockedIp->delete();

        return back()->with('status', "{$blockedIp->ip} can sign in again.");
    }

    private function emails(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) {
            foreach (preg_split('/[\s,;]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY) as $address) {
                if (! filter_var($address, FILTER_VALIDATE_EMAIL)) {
                    $fail("\"{$address}\" is not an email address.");
                }
            }
        };
    }

    private function addresses(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) {
            foreach (preg_split('/[\s,;]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY) as $address) {
                $ip = explode('/', $address)[0];
                if (! filter_var($ip, FILTER_VALIDATE_IP) || (str_contains($address, '/') && ! IpUtils::checkIp($ip, $address))) {
                    $fail("\"{$address}\" is not an IP address or range.");
                }
            }
        };
    }

    /** The secret address must not be one the website already uses. */
    private function unusedAddress(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) {
            $taken = collect(Route::getRoutes()->getRoutes())->map(fn ($route) => explode('/', $route->uri())[0])
                ->merge(Page::pluck('slug'))->merge(Article::pluck('slug'))->merge(array_keys(config('redirects', [])))
                ->map(fn ($slug) => trim((string) $slug, '/'))->filter()->unique();

            if ($taken->contains($value)) {
                $fail('That address is already used by the website. Pick another.');
            }
        };
    }
}
