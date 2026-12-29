<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The tabs that hold keys and sign-in rules are for Admins only. */
class SecretTabsAdminOnlyTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'correct-horse-battery';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function person(string $role): AdminUser
    {
        return AdminUser::create(['name' => ucfirst($role), 'email' => "{$role}@example.com", 'password' => self::PASSWORD, 'role' => $role]);
    }

    public function test_editors_cannot_open_or_change_the_key_and_security_tabs(): void
    {
        Setting::create(['key' => 'recaptcha_site_key', 'value' => 'keep-me']);
        $this->actingAs($this->person('editor'));

        foreach (['/admin/recaptcha', '/admin/gohighlevel', '/admin/google-sheets', '/admin/security'] as $address) {
            $this->get($address)->assertForbidden();
            $this->put($address, ['recaptcha_site_key' => 'changed'])->assertForbidden();
        }
        $this->post('/admin/recaptcha/check')->assertForbidden();
        $this->post('/admin/gohighlevel/test')->assertForbidden();
        $this->post('/admin/google-sheets/test')->assertForbidden();
        $this->post('/admin/security/block', ['ip' => '203.0.113.9'])->assertForbidden();

        $this->assertSame('keep-me', Setting::where('key', 'recaptcha_site_key')->value('value'));
    }

    public function test_editors_do_not_see_those_tabs_in_the_menu(): void
    {
        $this->actingAs($this->person('editor'))->get('/admin')->assertOk()
            ->assertDontSee('GHL Integration')
            ->assertDontSee('Google Sheets')
            ->assertDontSee('>reCAPTCHA<', false)
            ->assertDontSee('>Security<', false);
    }

    public function test_admins_still_open_all_four(): void
    {
        $this->actingAs($this->person('admin'));

        foreach (['/admin/recaptcha', '/admin/gohighlevel', '/admin/google-sheets', '/admin/security'] as $address) {
            $this->get($address)->assertOk();
        }
        $this->get('/admin')->assertOk()->assertSee('GHL Integration')->assertSee('Google Sheets');
    }
}
