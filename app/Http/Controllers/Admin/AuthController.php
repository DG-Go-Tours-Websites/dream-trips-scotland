<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnforceIdleTimeout;
use App\Models\AdminDraft;
use App\Models\AdminUser;
use App\Support\Security\LoginAddress;
use App\Support\Security\LoginGuard;
use App\Support\Security\Passkeys;
use App\Support\Security\TwoFactor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Signing in: password, then an authenticator-app or recovery code when the person has set one up;
 * or a passkey on its own. Every failure is counted by LoginGuard, which blocks an address that fails too often.
 */
class AuthController extends Controller
{
    /** Failed attempts allowed per email and connection before a one minute pause. */
    private const MAX_ATTEMPTS = 5;

    /** Failed attempts allowed per connection, across all emails, before the same pause. */
    private const MAX_PER_ADDRESS = 20;

    /** How long someone has to enter their code after the password. */
    private const PENDING_MINUTES = 10;

    public function __construct(private LoginGuard $guard, private TwoFactor $twoFactor, private Passkeys $passkeys) {}

    public function create(Request $request): View|RedirectResponse
    {
        $this->refuseIfBlocked($request, false);

        return Auth::check() ? redirect()->route('admin.dashboard') : view('admin.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->refuseIfBlocked($request, true);
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $email = Str::lower($credentials['email']);

        $keys = [
            "login|{$email}|{$request->ip()}" => self::MAX_ATTEMPTS,
            "login|{$request->ip()}" => self::MAX_PER_ADDRESS,
        ];
        foreach ($keys as $key => $limit) {
            if (RateLimiter::tooManyAttempts($key, $limit)) {
                throw ValidationException::withMessages(['email' => 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.']);
            }
        }

        $user = AdminUser::where('email', $credentials['email'])->first();
        // Always do the same work, so the time taken does not show whether the email exists.
        $valid = Hash::check($credentials['password'], $user->password ?? Cache::rememberForever('auth.dummy_hash', fn () => Hash::make(Str::random(24))));

        if (! $user || ! $valid) {
            foreach (array_keys($keys) as $key) {
                RateLimiter::hit($key);
            }
            $this->guard->failed($request->ip(), $email, 'password');
            throw ValidationException::withMessages(['email' => 'The email or password is not correct.']);
        }

        if ($user->hasTwoFactor()) {
            $request->session()->put('login.pending', ['id' => $user->id, 'remember' => $request->boolean('remember'), 'at' => now()->timestamp]);

            return redirect()->route('admin.two-factor');
        }

        return $this->signIn($request, $user, $request->boolean('remember'), 'password');
    }

    /** The code page, shown only to someone who has just entered a correct password. */
    public function challenge(Request $request): View|RedirectResponse
    {
        $this->refuseIfBlocked($request, false);

        return $this->pending($request) ? view('admin.auth.two-factor') : redirect(LoginAddress::url());
    }

    public function verifyChallenge(Request $request): RedirectResponse
    {
        $this->refuseIfBlocked($request, true);
        $pending = $this->pending($request);
        $user = $pending ? AdminUser::find($pending['id']) : null;
        if (! $user) {
            return redirect(LoginAddress::url())->with('error', 'Your sign-in took too long. Please start again.');
        }

        $data = $request->validate(['code' => ['nullable', 'string', 'max:40'], 'recovery_code' => ['nullable', 'string', 'max:40']]);
        $key = "two-factor|{$user->id}|{$request->ip()}";
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            throw ValidationException::withMessages(['code' => 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.']);
        }

        $ok = filled($data['recovery_code'] ?? null)
            ? $this->twoFactor->useRecoveryCode($user, $data['recovery_code'])
            : $this->twoFactor->verify($user, (string) ($data['code'] ?? ''));

        if (! $ok) {
            RateLimiter::hit($key);
            $this->guard->failed($request->ip(), $user->email, 'two_factor');
            throw ValidationException::withMessages([filled($data['recovery_code'] ?? null) ? 'recovery_code' : 'code' => 'That code is not correct.']);
        }

        RateLimiter::clear($key);

        return $this->signIn($request, $user, $pending['remember'], 'two_factor');
    }

    /** Options for the browser's passkey prompt. */
    public function passkeyOptions(Request $request): JsonResponse
    {
        $this->refuseIfBlocked($request, true);

        return response()->json(json_decode($this->passkeys->loginOptions($request)));
    }

    public function passkeyLogin(Request $request): JsonResponse
    {
        $this->refuseIfBlocked($request, true);
        $key = "passkey|{$request->ip()}";
        if (RateLimiter::tooManyAttempts($key, self::MAX_PER_ADDRESS)) {
            return response()->json(['message' => 'Too many attempts. Try again in a minute.'], 429);
        }

        $user = $this->passkeys->login($request, (string) $request->input('credential'));
        if (! $user) {
            RateLimiter::hit($key);
            $this->guard->failed($request->ip(), null, 'passkey');

            return response()->json(['message' => 'That passkey was not accepted.'], 422);
        }

        $redirect = $this->signIn($request, $user, $request->boolean('remember'), 'passkey');

        return response()->json(['redirect' => $redirect->getTargetUrl()]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(LoginAddress::url())->with('status', 'You have signed out.');
    }

    private function signIn(Request $request, AdminUser $user, bool $remember, string $method): RedirectResponse
    {
        Auth::login($user, $remember);
        $request->session()->forget('login.pending');
        $request->session()->regenerate();
        $request->session()->put(EnforceIdleTimeout::KEY, now()->timestamp); // the inactivity clock starts at sign-in
        $user->forceFill(['last_login_at' => now()])->save();
        RateLimiter::clear('login|'.Str::lower($user->email).'|'.$request->ip());
        $this->guard->succeeded($request->ip(), $user->email, $method);

        // Signed out by inactivity with changes not saved: back to that page, where RestoreDraft refills the form.
        $draft = AdminDraft::latestFor($user->id);
        if ($draft && AdminDraft::validPath($draft->path)) {
            return redirect($draft->path);
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    /** @return array{id: int, remember: bool, at: int}|null */
    private function pending(Request $request): ?array
    {
        $pending = $request->session()->get('login.pending');

        return $pending && now()->timestamp - $pending['at'] <= self::PENDING_MINUTES * 60 ? $pending : null;
    }

    private function refuseIfBlocked(Request $request, bool $askNetwork): void
    {
        if ($this->guard->isBlocked($request->ip(), $askNetwork)) {
            abort(response()->view('admin.auth.blocked', [], 403));
        }
    }
}
