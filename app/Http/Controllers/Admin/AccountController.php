<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminPasskey;
use App\Support\Security\Passkeys;
use App\Support\Security\PasswordPolicy;
use App\Support\Security\TwoFactor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/** "My account": the signed-in person's password, authenticator app, recovery codes and passkeys. */
class AccountController extends Controller
{
    private const SETUP_SECRET = 'two_factor.setup_secret';

    public function __construct(private TwoFactor $twoFactor, private Passkeys $passkeys) {}

    public function show(Request $request): View
    {
        $user = $request->user()->load('passkeys');
        $setupSecret = $request->session()->get(self::SETUP_SECRET);

        return view('admin.account', [
            'user' => $user,
            'setupSecret' => $setupSecret,
            'qr' => $setupSecret ? $this->twoFactor->qrSvg($setupSecret, $user->email) : null,
            'recoveryCodes' => session('recovery_codes'),
            'codesLeft' => $this->twoFactor->recoveryCodesLeft($user),
        ]);
    }

    public function password(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', 'confirmed', ...PasswordPolicy::rules($user->email, $user->name)],
        ], [], ['current_password' => 'current password']);

        $user->update(['password' => $data['password']]);
        // Every other browser signed in as this person is signed out.
        auth()->logoutOtherDevices($data['password']);

        return back()->with('status', 'Your password has been changed. Other devices have been signed out.');
    }

    /** Step 1: a new secret and QR code to scan. Nothing is switched on until a code from the app is entered. */
    public function startTwoFactor(Request $request): RedirectResponse
    {
        abort_if($request->user()->hasTwoFactor(), 404);
        $request->session()->put(self::SETUP_SECRET, $this->twoFactor->newSecret());

        return redirect()->route('admin.account')->withFragment('two-step');
    }

    /** Step 2: the person proves the app is working, then two-step sign-in is on and recovery codes are shown once. */
    public function confirmTwoFactor(Request $request): RedirectResponse
    {
        $secret = $request->session()->get(self::SETUP_SECRET);
        $data = $request->validate(['code' => ['required', 'string', 'max:20']]);

        if (! $secret || ! $this->twoFactor->checkNew($secret, $data['code'])) {
            throw ValidationException::withMessages(['code' => 'That code is not correct. Check the time on your phone and try again.']);
        }

        $user = $request->user();
        $user->forceFill(['two_factor_secret' => $secret, 'two_factor_confirmed_at' => now(), 'two_factor_last_step' => null])->save();
        $request->session()->forget(self::SETUP_SECRET);

        return redirect()->route('admin.account')->withFragment('two-step')
            ->with('status', 'Two-step sign-in is on.')->with('recovery_codes', $this->twoFactor->newRecoveryCodes($user));
    }

    public function cancelTwoFactorSetup(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SETUP_SECRET);

        return redirect()->route('admin.account');
    }

    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'current_password:web']]);
        $request->user()->forceFill(['two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null, 'two_factor_last_step' => null])->save();

        return redirect()->route('admin.account')->with('status', 'Two-step sign-in is off.');
    }

    public function recoveryCodes(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasTwoFactor(), 404);
        $request->validate(['password' => ['required', 'current_password:web']]);

        return redirect()->route('admin.account')->withFragment('two-step')
            ->with('status', 'New recovery codes made. The old ones no longer work.')
            ->with('recovery_codes', $this->twoFactor->newRecoveryCodes($request->user()));
    }

    /** Options for the browser to make a passkey. The password is asked first, so a stolen session cannot add one. */
    public function passkeyOptions(Request $request): JsonResponse
    {
        $request->validate(['password' => ['required', 'current_password:web']]);

        return response()->json(json_decode($this->passkeys->registrationOptions($request, $request->user()->load('passkeys'))));
    }

    public function storePasskey(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100'], 'credential' => ['required', 'string', 'max:20000']]);

        try {
            $passkey = $this->passkeys->register($request, $request->user(), $data['credential'], $data['name']);
        } catch (\Throwable) {
            return response()->json(['message' => 'The passkey could not be saved. Please try again.'], 422);
        }

        session()->flash('status', "Passkey “{$passkey->name}” added.");

        return response()->json(['redirect' => route('admin.account').'#passkeys']);
    }

    public function destroyPasskey(Request $request, AdminPasskey $passkey): RedirectResponse
    {
        abort_unless($passkey->admin_user_id === $request->user()->id, 404);
        $passkey->delete();

        return redirect()->route('admin.account')->withFragment('passkeys')->with('status', 'Passkey removed.');
    }
}
