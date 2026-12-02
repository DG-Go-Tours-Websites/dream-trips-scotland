<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\SendsEnquiries;
use Tests\TestCase;

/** The reCAPTCHA tab of the admin. Google is never contacted: every request is faked. */
class RecaptchaAdminTest extends TestCase
{
    use RefreshDatabase;
    use SendsEnquiries;

    private const SITE = 'site_key_0123456789_abcdefghij';

    private const SECRET = 'secret_key_0123456789_abcdefghi6MJ';

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepareEnquiries();
        $this->actingAs(AdminUser::create(['name' => 'Staff', 'email' => 'staff@example.com', 'password' => 'correct-horse-battery']));
    }

    private function save(array $fields)
    {
        $response = $this->put('/admin/recaptcha', $fields);
        $this->app->forgetScopedInstances();

        return $response;
    }

    public function test_the_tab_is_in_the_menu_and_opens(): void
    {
        $this->get('/admin')->assertSee('reCAPTCHA');
        $this->get('/admin/recaptcha')->assertOk()->assertSee('Your keys')->assertSee('Check the secret key');
    }

    public function test_keys_are_saved_and_the_secret_is_encrypted_and_never_shown(): void
    {
        $this->save(['recaptcha_site_key' => self::SITE, 'recaptcha_secret' => self::SECRET, 'recaptcha_enabled' => 1])
            ->assertSessionHasNoErrors()->assertRedirect('/admin/recaptcha');

        $stored = Setting::find('recaptcha_secret_key')->value;
        $this->assertNotSame(self::SECRET, $stored);
        $this->assertSame(self::SECRET, Crypt::decryptString($stored));

        $page = $this->get('/admin/recaptcha');
        $page->assertSee('Live keys in use (saved here)')->assertSee(self::SITE)->assertSee('i6MJ');
        $page->assertDontSee(self::SECRET)->assertDontSee($stored);
    }

    public function test_the_two_keys_must_be_given_together(): void
    {
        $this->save(['recaptcha_site_key' => self::SITE, 'recaptcha_enabled' => 1])->assertSessionHasErrors('recaptcha_secret');
        $this->save(['recaptcha_secret' => self::SECRET, 'recaptcha_enabled' => 1])->assertSessionHasErrors('recaptcha_secret');
        $this->save(['recaptcha_site_key' => 'short', 'recaptcha_secret' => self::SECRET])->assertSessionHasErrors('recaptcha_site_key');
        $this->assertNull(Setting::find('recaptcha_secret_key'));
    }

    public function test_a_blank_secret_keeps_the_saved_one_and_removing_it_needs_the_site_key_cleared(): void
    {
        $this->save(['recaptcha_site_key' => self::SITE, 'recaptcha_secret' => self::SECRET, 'recaptcha_enabled' => 1]);
        $stored = Setting::find('recaptcha_secret_key')->value;

        $this->save(['recaptcha_site_key' => self::SITE, 'recaptcha_enabled' => 1])->assertSessionHasNoErrors();
        $this->assertSame($stored, Setting::find('recaptcha_secret_key')->value);

        $this->save(['recaptcha_site_key' => self::SITE, 'forget_secret' => 1, 'recaptcha_enabled' => 1])->assertSessionHasErrors('recaptcha_secret');
        $this->assertSame($stored, Setting::find('recaptcha_secret_key')->value);

        $this->save(['forget_secret' => 1, 'recaptcha_enabled' => 1])->assertSessionHasNoErrors();
        $this->assertNull(Setting::find('recaptcha_secret_key'));
        $this->get('/admin/recaptcha')->assertSee('Live keys in use (from the server .env file)');
    }

    public function test_switching_it_off_lets_any_visitor_through_and_on_again_closes_it(): void
    {
        $this->save(['recaptcha_enabled' => 0])->assertSessionHasNoErrors();
        $this->get('/admin/recaptcha')->assertSee('reCAPTCHA is switched off');
        $this->get('/admin')->assertSee('reCAPTCHA is switched off');

        // No Google call is faked: with the check off, none may be made.
        $this->post('/enquiry', $this->enquiryData(['g-recaptcha-response' => null]))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('enquiries', 1);

        $this->save(['recaptcha_enabled' => 1]);
        Http::fake($this->fakeRecaptcha());
        $this->post('/enquiry', $this->enquiryData(['g-recaptcha-response' => 'bad']))->assertSessionHasErrors('g-recaptcha-response');
        $this->post('/enquiry', $this->enquiryData(['g-recaptcha-response' => null]))->assertSessionHasErrors('g-recaptcha-response');
    }

    public function test_the_secret_can_be_checked_with_google(): void
    {
        Http::fake([self::VERIFY_URL => Http::sequence()
            ->push(['success' => false, 'error-codes' => ['invalid-input-response']])
            ->push(['success' => false, 'error-codes' => ['invalid-input-secret']])
            ->pushFailedConnection()]);

        $this->post('/admin/recaptcha/check')->assertSessionHas('check', [true, 'Google accepts this secret key.']);
        $this->post('/admin/recaptcha/check')->assertSessionHas('check', fn ($check) => $check[0] === false && str_contains($check[1], 'does not recognise'));
        $this->post('/admin/recaptcha/check')->assertSessionHas('check', fn ($check) => $check[0] === false && str_contains($check[1], 'could not be reached'));

        config(['services.recaptcha.secret_key' => null]);
        $this->post('/admin/recaptcha/check')->assertSessionHas('check', fn ($check) => str_contains($check[1], 'no secret key'));
    }

    public function test_visitors_cannot_reach_the_tab(): void
    {
        auth()->logout();
        $this->get('/admin/recaptcha')->assertRedirect();
        $this->put('/admin/recaptcha', ['recaptcha_enabled' => 0])->assertRedirect();
        $this->assertNull(Setting::find('recaptcha_enabled'));
    }
}
