<?php

namespace Tests\Feature;

use App\Mail\NewEnquiry;
use App\Models\Enquiry;
use App\Models\Package;
use App\Models\Page;
use App\Models\QuizStep;
use App\Models\Setting;
use App\Support\Consent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ViewErrorBag;
use Tests\Concerns\SendsEnquiries;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    use RefreshDatabase, SendsEnquiries;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepareEnquiries();
    }

    public function test_an_enquiry_fails_without_consent(): void
    {
        Http::fake($this->fakeRecaptcha());

        foreach ([['consent' => null], ['consent' => '0'], ['consent_version' => 'old']] as $change) {
            $this->from('/contact-us')->post('/enquiry', $this->enquiryData($change))
                ->assertRedirect(url('/contact-us').'#contact-form')
                ->assertSessionHasErrors(array_key_first($change));
        }

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_an_enquiry_fails_without_a_passed_recaptcha(): void
    {
        Http::fake($this->fakeRecaptcha());

        foreach ([null, '', 'bad'] as $token) {
            $this->post('/enquiry', $this->enquiryData(['g-recaptcha-response' => $token]))
                ->assertSessionHasErrors('g-recaptcha-response');
        }

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_recaptcha_fails_closed_when_google_cannot_be_reached(): void
    {
        Http::fake([self::VERIFY_URL => fn () => throw new ConnectionException('unreachable')]);
        $this->post('/enquiry', $this->enquiryData())->assertSessionHasErrors('g-recaptcha-response');

        Http::swap(new Factory);
        Http::preventStrayRequests();
        Http::fake([self::VERIFY_URL => Http::response('Server error', 500)]);
        $this->post('/enquiry', $this->enquiryData())->assertSessionHasErrors('g-recaptcha-response');

        config(['services.recaptcha.secret_key' => null]);
        $this->post('/enquiry', $this->enquiryData())->assertSessionHasErrors('g-recaptcha-response');

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_a_valid_enquiry_is_saved_with_consent_evidence_and_staff_are_emailed(): void
    {
        Http::fake($this->fakeRecaptcha());
        $this->freezeSecond();

        $response = $this
            ->withCookie('dts_first', $this->touch(['utm_source' => 'google', 'gclid' => 'first-click', 'landing_page' => 'http://localhost/self-drive']))
            ->withCookie('dts_last', $this->touch(['utm_source' => 'bing', 'referrer' => 'https://www.bing.com/']))
            ->withHeaders(['User-Agent' => 'Test Browser'])
            ->post('/enquiry', $this->enquiryData(['page_url' => url('contact-us'), 'special_request' => "Window seat\nPlease <script>x</script>"]));

        $enquiry = Enquiry::sole();
        $response->assertRedirect('/thank-you')->assertSessionHas('enquiry.id', $enquiry->id);

        $this->assertSame('ada@example.com', $enquiry->email);
        $this->assertSame('+12125550147', $enquiry->phone);
        $this->assertSame('new', $enquiry->status);
        $this->assertTrue($enquiry->consent);
        $this->assertSame(Consent::text(), $enquiry->consent_text);
        $this->assertStringContainsString('Example Legal Ltd', $enquiry->consent_text);
        $this->assertSame(Consent::VERSION, $enquiry->consent_version);
        $this->assertEquals(now(), $enquiry->consented_at);
        $this->assertSame('127.0.0.1', $enquiry->ip_address);
        $this->assertSame('Test Browser', $enquiry->user_agent);
        $this->assertSame(url('contact-us'), $enquiry->page_url);
        $this->assertSame('first-click', $enquiry->first_touch['gclid']);
        $this->assertSame('bing', $enquiry->source);
        $this->assertSame("Window seat\nPlease x", $enquiry->special_request);
        $this->assertSame('off', $enquiry->ghl_status);

        Mail::assertSent(NewEnquiry::class, fn (NewEnquiry $mail) => $mail->hasTo('staff@example.com')
            && $mail->hasTo('sales@example.com') && $mail->hasReplyTo('ada@example.com'));
        Http::assertSentCount(1); // reCAPTCHA only: GoHighLevel is off
    }

    public function test_the_package_name_and_survey_answers_come_from_the_database(): void
    {
        Http::fake($this->fakeRecaptcha());
        $package = Package::create(['title' => 'Real Tour', 'slug' => 'real-tour']);
        $step = QuizStep::create(['key' => 'season', 'question' => 'When?']);
        $step->options()->create(['label' => 'Summer months', 'value' => 'Summer']);

        $this->post('/enquiry', $this->enquiryData([
            'package_id' => $package->id,
            'package_name' => 'Forged name',
            'quiz' => ['season' => 'Summer', 'invented' => 'value'],
        ]))->assertRedirect('/thank-you');

        $enquiry = Enquiry::sole();
        $this->assertSame('Real Tour', $enquiry->package_name);
        $this->assertSame([['key' => 'season', 'question' => 'When?', 'answer' => 'Summer months']], $enquiry->quiz_answers);
    }

    public function test_bad_details_are_rejected_before_recaptcha_is_asked(): void
    {
        $cases = [
            'phone' => ['phone' => '12345'],
            'email' => ['email' => 'not-an-address'],
            'first_name' => ['first_name' => 'see www.spam.example'],
            'travel_date' => ['travel_date' => '2000-01-01'],
        ];

        foreach ($cases as $field => $change) {
            $this->post('/enquiry', $this->enquiryData($change))->assertSessionHasErrors($field);
        }

        Http::assertNothingSent();
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_the_travel_date_is_required_with_a_clear_message(): void
    {
        Http::fake($this->fakeRecaptcha());

        foreach ([null, ''] as $empty) {
            $this->post('/enquiry', $this->enquiryData(['travel_date' => $empty]))
                ->assertSessionHasErrors(['travel_date' => 'Please choose your preferred travel date.']);
        }

        $this->post('/enquiry', $this->enquiryData(['travel_date' => 'next summer']))
            ->assertSessionHasErrors(['travel_date' => 'Please choose a valid travel date.']);

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_every_form_marks_the_travel_date_as_required(): void
    {
        Page::create(['slug' => 'contact-us', 'title' => 'Contact'])->sections()->create(['key' => 'contact', 'data' => ['heading' => 'Contact', 'map_heading' => 'Find us']]);

        $html = $this->get('/contact-us')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<input[^>]*name="travel_date"[^>]*\brequired\b/s', $html);
    }

    public function test_a_filled_honeypot_is_discarded_quietly(): void
    {
        Http::fake($this->fakeRecaptcha());

        $this->post('/enquiry', $this->enquiryData(['website' => 'https://spam.example']))
            ->assertRedirect('/thank-you')->assertSessionMissing('enquiry');

        $this->assertDatabaseCount('enquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_attempts_are_limited_per_connection(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/enquiry', $this->enquiryData(['consent' => null]));
        }

        $this->post('/enquiry', $this->enquiryData())->assertRedirect()->assertSessionHas('enquiry_limited');
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_the_thank_you_page_records_a_conversion_only_straight_after_sending(): void
    {
        Page::create(['slug' => 'thank-you', 'title' => 'Thank You', 'noindex' => true])->sections()->create([
            'key' => 'thank_you',
            'data' => ['type' => 'thank-you', 'heading' => 'Thank you', 'subheading' => 'Thanks', 'paragraphs' => []],
        ]);

        $this->withSession(['enquiry' => ['id' => 7, 'first_name' => 'Ada', 'form_name' => 'Contact page', 'package_name' => null]])
            ->get('/thank-you')->assertSee('Thank you, Ada.')->assertSee('enquiry_conversion')->assertSee('noindex');

        $this->flushSession();
        $this->get('/thank-you')->assertOk()->assertDontSee('enquiry_conversion');
    }

    public function test_first_touch_is_kept_and_latest_touch_updated_for_thirty_days(): void
    {
        Page::create(['slug' => 'about-us', 'title' => 'About']);
        $read = fn ($response, string $name) => json_decode((string) $response->getCookie($name)?->getValue(), true);

        $first = $this->get('/about-us?utm_source=google&gclid=abc');
        $this->assertSame('google', $read($first, 'dts_first')['utm_source']);
        $this->assertSame('abc', $read($first, 'dts_last')['gclid']);
        $cookies = ['dts_first' => $first->getCookie('dts_first')->getValue(), 'dts_last' => $first->getCookie('dts_last')->getValue()];

        // Each real request starts with an empty cookie queue; the test application is reused.
        $newRequest = fn () => $this->app['cookie']->flushQueuedCookies();

        // A direct visit changes nothing.
        $newRequest();
        $this->withCookies($cookies)->get('/about-us')->assertCookieMissing('dts_first')->assertCookieMissing('dts_last');

        // A new campaign replaces the latest touch only.
        $newRequest();
        $later = $this->withCookies($cookies)->get('/about-us?utm_source=newsletter');
        $later->assertCookieMissing('dts_first');
        $this->assertSame('newsletter', $read($later, 'dts_last')['utm_source']);

        // After thirty days the old first touch is forgotten.
        $newRequest();
        $this->travel(31)->days();
        $fresh = $this->withCookies($cookies)->get('/about-us?utm_source=later');
        $this->assertSame('later', $read($fresh, 'dts_first')['utm_source']);
    }

    public function test_refusing_marketing_cookies_keeps_attribution_for_the_session_only(): void
    {
        Page::create(['slug' => 'about-us', 'title' => 'About']);

        $this->withUnencryptedCookie('dts_consent', 'a1m0')->get('/about-us?utm_source=google')
            ->assertCookieMissing('dts_first')
            ->assertSessionHas('attribution.first.utm_source', 'google');
    }

    public function test_tag_manager_loads_only_when_set_and_starts_with_consent_refused(): void
    {
        Page::create(['slug' => 'about-us', 'title' => 'About']);
        $this->get('/about-us')->assertDontSee('googletagmanager.com');

        Setting::create(['key' => 'gtm_id', 'value' => 'GTM-ABC1234']);
        $this->app->forgetScopedInstances();

        $this->get('/about-us')->assertSeeInOrder(["'consent', 'default'", 'googletagmanager.com/gtm.js', 'GTM-ABC1234'], false);
    }

    public function test_the_contact_fields_carry_the_oai_classes_and_keep_their_own(): void
    {
        view()->share('errors', new ViewErrorBag);
        $html = Blade::render('<x-enquiry-form uid="t" form="Test" extended />');

        foreach (['first_name' => 'oai-first-name', 'last_name' => 'oai-last-name', 'email' => 'oai-email', 'country_code' => 'oai-phone-cc', 'phone' => 'oai-phone'] as $name => $class) {
            $this->assertMatchesRegularExpression('/<(?:input|select) class="field '.preg_quote($class, '/').'"[^>]* name="'.$name.'"/', $html, "{$name} should have {$class} next to its own field class");
        }
        // This form has no full name or postal code field, so those classes are not used.
        $this->assertStringNotContainsString('oai-full-name', $html);
        $this->assertStringNotContainsString('oai-postal-code', $html);
    }
}
