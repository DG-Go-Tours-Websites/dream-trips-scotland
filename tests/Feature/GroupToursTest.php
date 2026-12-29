<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupToursTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // The real definition, with no images (so no image processing) and the pages it needs to read from.
        $definition = (require database_path('seeders/pages/37-group-tours.php'))(fn () => 0)['group-tours'];
        $sections = $definition['sections'];
        unset($definition['sections']);

        $page = Page::create(['slug' => 'group-tours'] + $definition);
        foreach (array_keys($sections) as $order => $key) {
            $page->sections()->create(['key' => $key, 'data' => $sections[$key], 'sort_order' => $order + 1, 'is_active' => true]);
        }

        $home = Page::create(['slug' => 'home', 'title' => 'Home', 'seo_title' => 'Home']);
        $shared = Page::create(['slug' => 'shared', 'title' => 'Shared', 'seo_title' => 'Shared']);
        $home->sections()->create(['key' => 'payments', 'sort_order' => 1, 'is_active' => true, 'data' => ['eyebrow' => 'x', 'heading' => 'Pay', 'text' => 't', 'button' => 'b', 'items' => []]]);
        $home->sections()->create(['key' => 'why', 'sort_order' => 2, 'is_active' => true, 'data' => ['eyebrow' => 'x', 'heading' => 'Why', 'text' => 't', 'button' => 'b', 'image' => 0, 'items' => []]]);
        $home->sections()->create(['key' => 'gallery', 'sort_order' => 3, 'is_active' => true, 'data' => ['eyebrow' => 'x', 'heading' => 'Gallery', 'text' => 't', 'items' => []]]);
        $shared->sections()->create(['key' => 'custom_cta', 'sort_order' => 1, 'is_active' => true, 'data' => ['type' => 'custom-cta', 'eyebrow' => 'x', 'heading' => 'Cta', 'text' => 't', 'trust' => [], 'button' => 'b']]);
    }

    public function test_the_group_tours_page_is_served_with_its_sections_in_order(): void
    {
        $response = $this->get('/group-tours')->assertOk();
        $html = $response->getContent();

        $order = ['Crafted Group Tours', 'Most Trusted Group Tour Experts', 'Our Most Popular Group Tours', 'Top Rated Group Tours', 'Right Tour for Your Group', 'Simple Secure Payments No Worries Ever', 'Why Travellers Choose Our Group Tours', 'The Benefits of Traveling With Us', 'Discover the Best of Scotland', 'What Our Guests Say', 'Create Unforgettable Moments Together'];
        $last = -1;
        foreach ($order as $text) {
            $at = strpos($html, $text);
            $this->assertNotFalse($at, "Missing: $text");
            $this->assertGreaterThan($last, $at, "Out of order: $text");
            $last = $at;
        }
    }

    public function test_it_is_a_real_page_not_the_old_redirect_and_uses_the_landing_header(): void
    {
        $this->get('/group-tours')->assertOk()->assertSee('Start Your Adventure')->assertDontSee('id="site-menu"', false);
    }

    public function test_every_journey_bullet_uses_the_old_pages_flag_picture(): void
    {
        $html = $this->get('/group-tours')->assertOk()->getContent();

        $this->assertSame(9, substr_count($html, 'images/icons/group-flag.png'));
        $this->assertFileExists(public_path('images/icons/group-flag.png'));
    }

    public function test_on_a_phone_the_stats_and_about_are_hidden_and_three_rows_are_carousels(): void
    {
        $page = Page::where('slug', 'group-tours')->first();
        $this->assertTrue($page->sections()->where('key', 'stats')->first()->data['hide_on_mobile']);
        $this->assertTrue($page->sections()->where('key', 'about')->first()->data['hide_on_mobile']);

        $html = $this->get('/group-tours')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<section[^>]*max-md:hidden[^>]*aria-label="Our figures"/', $html);
        $this->assertStringContainsString('aria-label="Guided journeys"', $html);
        $this->assertStringContainsString('aria-label="Why choose us"', $html);
        $this->assertStringContainsString('aria-label="Guest reviews"', $html);
        $this->assertStringContainsString('max-md:w-[85%]', $html);
        $this->assertStringNotContainsString('max-md:flex-col', $html);
    }
}
