<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Support\Security\PasswordPolicy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => AdminUser::with('passkeys')->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new AdminUser]);
    }

    public function store(Request $request): RedirectResponse
    {
        AdminUser::create($this->validated($request, new AdminUser));

        return redirect()->route('admin.users.index')->with('status', 'User added. Give them their password privately.');
    }

    public function edit(AdminUser $user): View
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, AdminUser $user): RedirectResponse
    {
        $data = array_filter($this->validated($request, $user));
        // Nobody changes their own role, so there is always an Admin left.
        if ($user->is($request->user())) {
            unset($data['role']);
        }
        $user->update($data);

        return redirect()->route('admin.users.index')->with('status', 'User saved.');
    }

    public function destroy(Request $request, AdminUser $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Locked, so two people cannot delete each other and leave no account at all.
        $deleted = DB::transaction(function () use ($user) {
            if (AdminUser::lockForUpdate()->count() <= 1) {
                return false;
            }

            return (bool) $user->delete();
        });

        return $deleted
            ? redirect()->route('admin.users.index')->with('status', 'User deleted.')
            : back()->with('error', 'The last account cannot be deleted.');
    }

    /** For someone who has lost their phone: switches off their authenticator app and removes their passkeys. They sign in with their password, then set a second step up again. */
    public function resetSecurity(Request $request, AdminUser $user): RedirectResponse
    {
        $user->forceFill(['two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null, 'two_factor_last_step' => null])->save();
        $user->passkeys->each->delete();

        return back()->with('status', "Two-step sign-in and passkeys removed for {$user->email}.");
    }

    private function validated(Request $request, AdminUser $user): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'role' => ['sometimes', 'required', Rule::in(array_keys(AdminUser::ROLES))],
            'email' => ['required', 'email', 'max:190', Rule::unique('admin_users', 'email')->ignore($user->id)],
            // Required for a new account; blank keeps the current one when editing.
            'password' => [$user->exists ? 'nullable' : 'required', 'confirmed', ...PasswordPolicy::rules($request->input('email'), $request->input('name'))],
        ]);
    }
}
