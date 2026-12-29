<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LuxuryToursTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // The real definition, with no images (so no image processing) and the pages it needs to read from.
        $definition = (require database_path('seeders/pages/38-luxury-tours.php'))(fn () => 0)['luxury-tours'];
        $sections = $definition['sections'];
        unset($definition['sections']);

        $page = Page::create(['slug' => 'luxury-tours'] + $definition);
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

    public function test_the_luxury_tours_page_is_served_with_its_sections_in_order(): void
    {
        $html = $this->get('/luxury-tours')->assertOk()->getContent();

        $order = ['Discerning Traveler', 'Why travel with us', 'Luxury Scotland Tours, Expertly Guided', 'Our Most Popular Luxury Tours', 'Top Luxury Tour Packages', 'Want a Luxury Tour Tailored', 'Discover Scotland the Stress-Fress Way', 'The Difference Behind Our', 'How We Make Travel Effortless', 'Discover the Best of Scotland', 'What Our Guests Say', 'Frequently Asked Question', 'Plan Your Luxury Scotland Tour'];
        $last = -1;
        foreach ($order as $text) {
            $at = strpos($html, $text);
            $this->assertNotFalse($at, "Missing: $text");
            $this->assertGreaterThan($last, $at, "Out of order: $text");
            $last = $at;
        }
    }

    public function test_it_is_a_real_page_with_the_landing_header_and_dark_top_bar(): void
    {
        $html = $this->get('/luxury-tours')->assertOk()->assertSee('Start Your Adventure')->assertDontSee('id="site-menu"', false)->getContent();

        $this->assertStringContainsString('bg-navy', $html);
        $this->assertStringContainsString('#c8a97e', $html);
    }

    public function test_the_gallery_is_the_scrolling_strip_with_two_sets(): void
    {
        $html = $this->get('/luxury-tours')->assertOk()->getContent();

        $this->assertStringContainsString('marquee-track', $html);
        $this->assertSame(2, substr_count($html, 'marquee-set'));
    }

    public function test_phone_layout_hides_two_sections_and_swipes_three_rows(): void
    {
        $page = Page::where('slug', 'luxury-tours')->first();
        $data = fn (string $key) => $page->sections()->where('key', $key)->first()->data;

        // Hidden below 768px.
        $this->assertTrue($data('trust')['hide_on_mobile']);
        $this->assertTrue($data('about')['hide_on_mobile']);
        $this->assertTrue($data('benefits')['hide_text_on_mobile']);

        // Swipeable rows, not stacked lists.
        $this->assertArrayNotHasKey('stack_on_phone', $data('journeys'));
        $this->assertArrayNotHasKey('stack_on_phone', $data('reviews'));
        $this->assertTrue($data('why')['phone_carousel']);
        $this->assertTrue($data('why')['hide_text_on_mobile']);
        $this->assertTrue($data('closing')['one_line_on_phone']);
        $first = collect($data('why')['items'])->firstWhere('phone_first', true);
        $this->assertSame('Your Journey Only', $first['title']);

        $html = $this->get('/luxury-tours')->assertOk()->getContent();
        $this->assertStringContainsString('max-md:order-first', $html);
        $this->assertStringContainsString('max-md:hidden', $html);
    }
}
