<?php

namespace Tests\Feature;

use App\Mail\LoginAlert;
use App\Models\ActivityLog;
use App\Models\AdminUser;
use App\Models\BlockedIp;
use App\Models\LoginAttempt;
use App\Models\Setting;
use App\Support\Security\PasswordPolicy;
use App\Support\Security\TwoFactor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'Correct-horse-9battery!';

    private AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = AdminUser::create(['name' => 'Staff', 'email' => 'staff@example.com', 'password' => self::PASSWORD]);
    }

    private function set(string $key, string $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    private function tryLogin(string $email, string $ip = '198.51.100.7')
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip])->post('/admin/login', ['email' => $email, 'password' => 'wrong']);
    }

    public function test_repeated_failures_block_the_address_and_email_the_alert_address(): void
    {
        Mail::fake();
        $this->set('security_max_failures', '3');
        $this->set('security_alert_email', 'owner@example.com');

        foreach (['a', 'b', 'c'] as $name) {
            $this->tryLogin("{$name}@example.com")->assertSessionHasErrors('email');
        }

        $this->assertSame(3, LoginAttempt::where('ip', '198.51.100.7')->where('successful', false)->count());
        $this->assertTrue(BlockedIp::where('ip', '198.51.100.7')->active()->exists());
        Mail::assertSent(LoginAlert::class, fn (LoginAlert $mail) => $mail->hasTo('owner@example.com') && $mail->ip === '198.51.100.7');
        Mail::assertSent(LoginAlert::class, 1);

        // Even the right password is refused from a blocked address.
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.7'])
            ->post('/admin/login', ['email' => 'staff@example.com', 'password' => self::PASSWORD])->assertForbidden();
        $this->assertGuest();

        // Another address is unaffected.
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.8'])
            ->post('/admin/login', ['email' => 'staff@example.com', 'password' => self::PASSWORD])->assertRedirect();
        $this->assertAuthenticated();
    }

    public function test_the_allowlist_is_never_blocked(): void
    {
        Mail::fake();
        $this->set('security_max_failures', '3');
        $this->set('security_allowlist', '198.51.100.0/24');

        foreach (['a', 'b', 'c', 'd'] as $name) {
            $this->tryLogin("{$name}@example.com");
        }

        $this->assertFalse(BlockedIp::exists());
        Mail::assertNothingSent();
    }

    public function test_the_block_ends_and_can_be_lifted(): void
    {
        BlockedIp::create(['ip' => '198.51.100.7', 'source' => 'local', 'blocked_until' => now()->subMinute()]);
        $this->tryLogin('a@example.com')->assertSessionHasErrors('email');

        $block = BlockedIp::create(['ip' => '198.51.100.9', 'source' => 'manual']);
        $this->tryLogin('a@example.com', '198.51.100.9')->assertForbidden();

        $this->actingAs($this->admin)->delete(route('admin.security.unblock', $block))->assertRedirect();
        $this->assertFalse(BlockedIp::where('ip', '198.51.100.9')->exists());
    }

    public function test_the_threat_network_refuses_listed_addresses_and_fails_open(): void
    {
        $this->set('threat_enabled', '1');
        $this->set('threat_api_key', Crypt::encryptString('key'));
        $this->set('threat_report', '1');

        Http::fake(['api.abuseipdb.com/*' => Http::sequence()
            ->push(['data' => ['abuseConfidenceScore' => 97]])
            ->push('nope', 500)
            ->push(['data' => ['abuseConfidenceScore' => 10]])]);
        $this->tryLogin('a@example.com', '93.184.216.34')->assertForbidden();
        $this->assertSame('network', BlockedIp::where('ip', '93.184.216.34')->value('source'));
        Http::assertSent(fn ($request) => $request->hasHeader('Key', 'key'));

        // Not reachable: normal sign-in carries on.
        Cache::flush();
        $this->tryLogin('a@example.com', '93.184.216.35')->assertSessionHasErrors('email');

        // A low score passes.
        $this->tryLogin('a@example.com', '93.184.216.36')->assertSessionHasErrors('email');
    }

    public function test_blocking_reports_the_address_to_the_network_when_switched_on(): void
    {
        Mail::fake();
        Http::fake(['api.abuseipdb.com/*' => Http::response(['data' => ['abuseConfidenceScore' => 0]])]);
        $this->set('threat_enabled', '1');
        $this->set('threat_api_key', Crypt::encryptString('key'));
        $this->set('threat_report', '1');
        $this->set('security_max_failures', '3');

        foreach (['a', 'b', 'c'] as $name) {
            $this->tryLogin("{$name}@example.com", '93.184.216.40');
        }

        Http::assertSent(fn ($request) => str_contains($request->url(), '/report') && $request['ip'] === '93.184.216.40' && ! str_contains(json_encode($request->data()), '@'));
    }

    public function test_the_password_rules(): void
    {
        $passes = fn (string $password) => Validator::make(['password' => $password], ['password' => PasswordPolicy::rules('staff@example.com', 'Staff Person')])->passes();

        $this->assertFalse($passes('Short1!a'));
        $this->assertFalse($passes('alllowercase123!!'));
        $this->assertFalse($passes('NoNumbersOrSymbols'));
        $this->assertFalse($passes('NoSymbolsHere12345'));
        $this->assertFalse($passes('Staff-Person-1234!'));
        $this->assertTrue($passes('Correct-horse-9battery!'));
    }

    public function test_two_step_setup_sign_in_replay_and_recovery(): void
    {
        $google = new Google2FA;
        $this->actingAs($this->admin)->post(route('admin.account.two-factor.start'))->assertRedirect();
        $secret = session('two_factor.setup_secret');
        $this->assertNotEmpty($secret);
        $this->assertFalse($this->admin->fresh()->hasTwoFactor());

        $this->post(route('admin.account.two-factor.confirm'), ['code' => '000000'])->assertSessionHasErrors('code');
        $this->post(route('admin.account.two-factor.confirm'), ['code' => $google->getCurrentOtp($secret)])->assertSessionHas('recovery_codes');

        $user = $this->admin->fresh();
        $this->assertTrue($user->hasTwoFactor());
        $this->assertSame($secret, $user->two_factor_secret);
        $this->assertNotSame($secret, $user->getRawOriginal('two_factor_secret'), 'stored encrypted');
        $this->assertCount(8, $user->two_factor_recovery_codes);

        // The password alone no longer signs in.
        auth()->logout();
        $this->post('/admin/login', ['email' => 'staff@example.com', 'password' => self::PASSWORD])->assertRedirect(route('admin.two-factor'));
        $this->assertGuest();
        $this->get('/admin')->assertRedirect();

        $this->post(route('admin.two-factor.verify'), ['code' => '000000'])->assertSessionHasErrors('code');
        $this->assertGuest();

        $code = $google->getCurrentOtp($secret);
        $this->post(route('admin.two-factor.verify'), ['code' => $code])->assertRedirect();
        $this->assertAuthenticated();

        // The same code cannot be used twice.
        auth()->logout();
        $this->flushSession();
        $this->post('/admin/login', ['email' => 'staff@example.com', 'password' => self::PASSWORD]);
        $this->post(route('admin.two-factor.verify'), ['code' => $code])->assertSessionHasErrors('code');
        $this->assertGuest();

        // A recovery code works once.
        $codes = $this->twoFactorCodes($user);
        $this->post(route('admin.two-factor.verify'), ['recovery_code' => $codes[0]])->assertRedirect();
        $this->assertAuthenticated();
        auth()->logout();
        $this->flushSession();
        $this->post('/admin/login', ['email' => 'staff@example.com', 'password' => self::PASSWORD]);
        $this->post(route('admin.two-factor.verify'), ['recovery_code' => $codes[0]])->assertSessionHasErrors('recovery_code');
    }

    /** Fresh recovery codes for a signed-out test (the plain codes are only ever shown once). */
    private function twoFactorCodes(AdminUser $user): array
    {
        return app(TwoFactor::class)->newRecoveryCodes($user);
    }

    public function test_turning_two_step_off_needs_the_password(): void
    {
        $this->admin->forceFill(['two_factor_secret' => (new Google2FA)->generateSecretKey(), 'two_factor_confirmed_at' => now()])->save();
        $this->actingAs($this->admin);

        $this->delete(route('admin.account.two-factor.disable'), ['password' => 'wrong'])->assertSessionHasErrors('password');
        $this->assertTrue($this->admin->fresh()->hasTwoFactor());
        $this->delete(route('admin.account.two-factor.disable'), ['password' => self::PASSWORD])->assertRedirect();
        $this->assertFalse($this->admin->fresh()->hasTwoFactor());
    }

    public function test_changing_the_password_needs_the_old_one_and_a_strong_new_one(): void
    {
        $this->actingAs($this->admin);
        $this->put(route('admin.account.password'), ['current_password' => 'bad', 'password' => 'New-strong-pass-7!', 'password_confirmation' => 'New-strong-pass-7!'])->assertSessionHasErrors('current_password');
        $this->put(route('admin.account.password'), ['current_password' => self::PASSWORD, 'password' => 'weakpassword', 'password_confirmation' => 'weakpassword'])->assertSessionHasErrors('password');
        $this->put(route('admin.account.password'), ['current_password' => self::PASSWORD, 'password' => 'New-strong-pass-7!', 'password_confirmation' => 'New-strong-pass-7!'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('New-strong-pass-7!', $this->admin->fresh()->password));
    }

    public function test_the_secret_sign_in_address(): void
    {
        $this->set('admin_login_path', 'team-entrance-7');

        $this->get('/admin/login')->assertNotFound();
        $this->get('/admin')->assertNotFound();
        $this->get('/team-entrance-7')->assertOk()->assertSee('Sign in');

        $this->post('/team-entrance-7', ['email' => 'staff@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/team-entrance-7', ['email' => 'staff@example.com', 'password' => self::PASSWORD])->assertRedirect();
        $this->assertAuthenticated();

        // Posting to any other address is just a missing page.
        auth()->logout();
        $this->post('/not-the-address', ['email' => 'staff@example.com', 'password' => self::PASSWORD])->assertNotFound();
        $this->assertGuest();
    }

    public function test_the_secret_address_cannot_be_one_the_site_uses(): void
    {
        $this->actingAs($this->admin);
        $base = ['security_max_failures' => 10, 'security_window_minutes' => 15, 'security_block_minutes' => 60, 'threat_min_score' => 75];

        $this->put(route('admin.security.update'), $base + ['admin_login_path' => 'packages'])->assertSessionHasErrors('admin_login_path');
        $this->put(route('admin.security.update'), $base + ['admin_login_path' => 'ab'])->assertSessionHasErrors('admin_login_path');
        $this->put(route('admin.security.update'), $base + ['admin_login_path' => 'team-entrance-7'])->assertSessionHasNoErrors();
        $this->assertSame('team-entrance-7', Setting::find('admin_login_path')->value);
    }

    public function test_requiring_two_step_needs_it_for_yourself_first_and_then_redirects_others(): void
    {
        $this->actingAs($this->admin);
        $base = ['security_max_failures' => 10, 'security_window_minutes' => 15, 'security_block_minutes' => 60, 'threat_min_score' => 75];

        $this->put(route('admin.security.update'), $base + ['security_require_2fa' => 1])->assertSessionHasErrors('security_require_2fa');

        $this->set('security_require_2fa', '1');
        $this->get('/admin')->assertRedirect(route('admin.account'));
        $this->get(route('admin.account'))->assertOk();

        $this->admin->forceFill(['two_factor_secret' => (new Google2FA)->generateSecretKey(), 'two_factor_confirmed_at' => now()])->save();
        $this->get('/admin')->assertOk();
    }

    public function test_the_threat_key_is_saved_encrypted_and_never_shown(): void
    {
        $this->actingAs($this->admin);
        $base = ['security_max_failures' => 10, 'security_window_minutes' => 15, 'security_block_minutes' => 60, 'threat_min_score' => 75];

        $this->put(route('admin.security.update'), $base + ['threat_enabled' => 1])->assertSessionHasErrors('threat_api_key');
        $this->put(route('admin.security.update'), $base + ['threat_enabled' => 1, 'threat_api_key' => 'sekret-key-123'])->assertSessionHasNoErrors();

        $this->assertStringNotContainsString('sekret-key-123', Setting::find('threat_api_key')->value);
        $this->get(route('admin.security.edit'))->assertOk()->assertDontSee('sekret-key-123');
    }

    public function test_history_hides_security_secrets(): void
    {
        $this->actingAs($this->admin);
        $this->post(route('admin.account.two-factor.start'));
        $secret = session('two_factor.setup_secret');
        $this->post(route('admin.account.two-factor.confirm'), ['code' => (new Google2FA)->getCurrentOtp($secret)]);

        $this->assertNotEmpty($secret);
        $this->assertTrue(ActivityLog::exists());
        foreach (ActivityLog::all() as $row) {
            $this->assertStringNotContainsString((string) $secret, json_encode($row->toArray()));
        }
    }

    public function test_the_security_pages_need_signing_in_and_show_for_staff(): void
    {
        $this->get(route('admin.security.edit'))->assertRedirect();
        $this->get(route('admin.account'))->assertRedirect();

        $this->actingAs($this->admin);
        $this->get(route('admin.security.edit'))->assertOk()->assertSee('Brute-force protection');
        $this->get(route('admin.account'))->assertOk()->assertSee('Passkeys');
    }

    public function test_passkey_options_need_the_password_and_the_sign_in_options_are_public(): void
    {
        $this->actingAs($this->admin);
        $this->postJson(route('admin.account.passkeys.options'), ['password' => 'wrong'])->assertStatus(422);
        $this->postJson(route('admin.account.passkeys.options'), ['password' => self::PASSWORD])
            ->assertOk()->assertJsonStructure(['challenge', 'rp', 'user' => ['id'], 'pubKeyCredParams']);

        auth()->logout();
        $this->postJson(route('admin.passkey.options'))->assertOk()->assertJsonStructure(['challenge']);
        $this->postJson(route('admin.passkey.login'), ['credential' => 'garbage'])->assertStatus(422);
        $this->assertGuest();
    }
}
