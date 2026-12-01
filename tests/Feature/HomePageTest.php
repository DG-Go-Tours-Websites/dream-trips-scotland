<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Page;
use App\Models\Setting;
use App\Models\TourType;
use App\Support\Consent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        Setting::create(['key' => 'legal_name', 'value' => 'Example Legal Ltd']);
        Page::create(['slug' => 'home', 'title' => 'Home', 'seo_title' => 'Home title', 'meta_description' => 'Home description']);
    }

    public function test_home_page_renders_with_its_own_title_description_and_canonical(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Home title</title>', false)
            ->assertSee('content="Home description"', false)
            ->assertSee('rel="canonical"', false);
    }

    public function test_consent_checkbox_uses_the_exact_wording_and_is_unticked(): void
    {
        $this->assertSame(
            'I agree to the Terms and Conditions and Privacy Policy provided by Example Legal Ltd. By providing my phone number, I consent to receive SMS messages from Example Legal Ltd regarding my enquiry, booking updates, itinerary updates, reminders, and customer support. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.',
            Consent::text(),
        );

        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('name="consent" value="1" required', $html);
        $this->assertStringNotContainsString('checked', substr($html, strpos($html, 'name="consent"'), 80));
    }

    public function test_enquiries_are_not_silently_accepted_before_sending_is_connected(): void
    {
        $this->from('/')->post('/enquiry', ['uid' => 'quiz'])
            ->assertRedirect('/')
            ->assertSessionHas('enquiry_unavailable');
    }

    public function test_preview_servers_ask_search_engines_not_to_index(): void
    {
        $this->get('/')->assertHeaderMissing('X-Robots-Tag')->assertDontSee('name="robots"', false);

        config(['site.noindex' => true]);

        $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertSee('content="noindex, nofollow"', false);
    }

    public function test_a_featured_package_is_listed_and_its_countdown_hides_after_expiry(): void
    {
        Page::first()->sections()->create([
            'key' => 'packages',
            'data' => ['eyebrow' => 'Journeys', 'heading' => 'Packages', 'text' => 'Intro', 'more' => 'More'],
        ]);
        $type = TourType::create(['slug' => 'self-drive', 'name' => 'Self Drive', 'packages_heading' => 'Self-Drive Packages']);
        $package = Package::create([
            'title' => 'Test Tour', 'slug' => 'test-tour', 'tour_type_id' => $type->id, 'price' => 999,
            'is_featured' => true, 'urgency_style' => 'price_rise', 'offer_ends_at' => now()->addDays(3),
        ]);

        $this->get('/')->assertSee('Test Tour')->assertSee('Prices go up in 3 days');

        $this->travel(4)->days();

        $this->assertNull($package->fresh()->urgencyText());
        $this->get('/')->assertSee('Test Tour')->assertDontSee('Prices go up in');
    }
}
