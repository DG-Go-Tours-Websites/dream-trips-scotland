<?php

namespace Tests\Feature;

use App\Http\Middleware\EnforceIdleTimeout;
use App\Models\AdminUser;
use App\Models\Setting;
use App\Support\Security\SecuritySettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Automatic sign-out of an admin who has been inactive. */
class IdleTimeoutTest extends TestCase
{
    use RefreshDatabase;

    private AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = AdminUser::create(['name' => 'Staff', 'email' => 'staff@example.com', 'password' => 'correct-horse-battery']);
    }

    /** Act as the admin whose last activity was $minutes ago. */
    private function idleFor(float $minutes): static
    {
        return $this->actingAs($this->admin)->withSession([EnforceIdleTimeout::KEY => now()->subSeconds((int) ($minutes * 60))->timestamp]);
    }

    public function test_an_admin_inactive_for_too_long_is_signed_out_and_sent_to_the_sign_in_page(): void
    {
        $this->idleFor(31)->get('/admin/pages')
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('notice', fn ($message) => str_contains($message, 'inactive for 30 minutes'));

        $this->assertGuest();
        $this->get('/admin/pages')->assertRedirect(route('admin.login')); // and the session is really gone
    }

    public function test_the_sign_in_page_explains_why_the_admin_was_signed_out(): void
    {
        $this->idleFor(31)->get('/admin');

        $this->get(route('admin.login'))->assertOk()->assertSee('You were signed out because you were inactive for 30 minutes.');
    }

    public function test_an_active_admin_stays_signed_in_and_the_clock_restarts(): void
    {
        $this->idleFor(29)->get('/admin/pages')->assertOk();

        $this->assertAuthenticated();
        $this->assertEqualsWithDelta(now()->timestamp, session(EnforceIdleTimeout::KEY), 2);
    }

    public function test_the_time_comes_from_the_security_setting(): void
    {
        Setting::create(['key' => 'security_idle_minutes', 'value' => '10']);

        $this->idleFor(9)->get('/admin/pages')->assertOk();
        $this->idleFor(11)->get('/admin/pages')->assertRedirect(route('admin.login'));
    }

    public function test_the_first_request_of_a_session_with_no_clock_starts_the_clock(): void
    {
        $this->actingAs($this->admin)->get('/admin')->assertOk();

        $this->assertEqualsWithDelta(now()->timestamp, session(EnforceIdleTimeout::KEY), 2);
    }

    public function test_a_script_request_gets_a_401_with_the_sign_in_address(): void
    {
        $this->idleFor(45)->getJson('/admin/session/status')
            ->assertUnauthorized()
            ->assertJson(['expired' => true, 'redirect' => route('admin.login')]);

        $this->assertGuest();
    }

    public function test_the_status_check_reports_time_left_without_counting_as_activity(): void
    {
        $this->idleFor(20)->getJson('/admin/session/status')->assertOk()->assertJson(['remaining' => 600]);

        $this->assertEqualsWithDelta(now()->subMinutes(20)->timestamp, session(EnforceIdleTimeout::KEY), 2);
    }

    public function test_staying_signed_in_restarts_the_clock(): void
    {
        $this->idleFor(29)->postJson('/admin/session/keep-alive')->assertOk()->assertJson(['remaining' => 1800]);

        $this->assertEqualsWithDelta(now()->timestamp, session(EnforceIdleTimeout::KEY), 2);
        $this->getJson('/admin/session/status')->assertOk();
    }

    public function test_staying_signed_in_is_too_late_once_time_is_up(): void
    {
        $this->idleFor(31)->postJson('/admin/session/keep-alive')->assertUnauthorized();

        $this->assertGuest();
    }

    public function test_the_timer_routes_need_signing_in(): void
    {
        $this->getJson('/admin/session/status')->assertUnauthorized();
        $this->postJson('/admin/session/keep-alive')->assertUnauthorized();
    }

    public function test_with_a_secret_sign_in_address_the_admin_is_sent_there_not_to_a_page_that_does_not_exist(): void
    {
        Setting::create(['key' => 'admin_login_path', 'value' => 'team-entrance-7']);

        $this->idleFor(31)->get('/admin')->assertRedirect(url('/team-entrance-7'));
        $this->idleFor(31)->getJson('/admin/session/status')->assertJson(['redirect' => url('/team-entrance-7')]);
    }

    public function test_signing_in_starts_the_clock(): void
    {
        $this->post(route('admin.login'), ['email' => 'staff@example.com', 'password' => 'correct-horse-battery'])->assertRedirect();

        $this->assertEqualsWithDelta(now()->timestamp, session(EnforceIdleTimeout::KEY), 2);
    }

    public function test_every_admin_page_carries_the_timer_with_the_current_setting(): void
    {
        Setting::create(['key' => 'security_idle_minutes', 'value' => '15']);

        $page = $this->actingAs($this->admin)->get('/admin/pages')->assertOk();

        $page->assertSee('idleTimeout(', false)->assertSee('Are you still there?')->assertSee('Stay signed in')->assertSee('Sign out now');
        $page->assertSee('\\u0022timeout\\u0022:900', false)->assertSee('\\u0022warn\\u0022:60', false);
        $page->assertSee('session\\\\\\/keep-alive', false)->assertSee('session\\\\\\/status', false);
    }

    public function test_the_sign_in_page_has_no_timer(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertDontSee('idleTimeout(', false);
    }

    public function test_the_length_is_set_on_the_security_tab_within_limits(): void
    {
        $this->actingAs($this->admin);
        $base = ['security_max_failures' => 10, 'security_window_minutes' => 15, 'security_block_minutes' => 60, 'threat_min_score' => 75];

        foreach (['4', '0', 'abc', (string) (config('session.lifetime') + 1)] as $bad) {
            $this->put(route('admin.security.update'), $base + ['security_idle_minutes' => $bad])->assertSessionHasErrors('security_idle_minutes');
        }

        $this->put(route('admin.security.update'), $base + ['security_idle_minutes' => '20'])->assertSessionHasNoErrors();
        $this->assertSame('20', Setting::find('security_idle_minutes')->value);
        $this->get(route('admin.security.edit'))->assertOk()->assertSee('Automatic sign-out')->assertSee('value="20"', false);

        $this->put(route('admin.security.update'), $base)->assertSessionHasNoErrors(); // left blank: the default
        $this->assertSame('30', Setting::find('security_idle_minutes')->value);
    }

    public function test_a_stored_value_outside_the_limits_is_brought_back_inside_them(): void
    {
        $settings = app(SecuritySettings::class);

        Setting::create(['key' => 'security_idle_minutes', 'value' => '1']);
        $this->assertSame(5, $settings->idleMinutes());

        Setting::find('security_idle_minutes')->update(['value' => '99999']);
        $this->assertSame((int) config('session.lifetime'), $settings->idleMinutes());
    }

    public function test_signing_out_by_hand_still_works_after_time_is_up(): void
    {
        $this->idleFor(60)->post(route('admin.logout'))->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
