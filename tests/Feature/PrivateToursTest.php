<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivateToursTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // The real definition, with no images (so no image processing) and the pages it needs to read from.
        $definition = (require database_path('seeders/pages/39-private-tours.php'))(fn () => 0)['private-tours'];
        $sections = $definition['sections'];
        unset($definition['sections']);

        $page = Page::create(['slug' => 'private-tours'] + $definition);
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

    public function test_the_private_tours_page_is_served_with_its_sections_in_order(): void
    {
        $html = $this->get('/private-tours')->assertOk()->getContent();

        $order = ['Crafted for You', 'Why travel with us', 'Your Own Private Experience', 'Our Most Popular Private Tours', 'Top Private Tour Packages', 'Looking for a Private Tour Made or You', 'Discover Scotland the Stress-Fress Way', 'Private Tours Done Differently', 'How We Make Travel Effortless', 'Discover the Best of Scotland', 'What Our Guests Say', 'Frequently Asked Question', 'Plan Your Private Scotland Tour'];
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
        $html = $this->get('/private-tours')->assertOk()->assertSee('Start Your Adventure')->assertDontSee('id="site-menu"', false)->getContent();

        $this->assertStringContainsString('bg-navy', $html);
        $this->assertStringContainsString('#c8a97e', $html);
    }

    public function test_the_about_band_uses_the_short_collage_and_why_takes_its_own_heights(): void
    {
        $page = Page::where('slug', 'private-tours')->first();
        $this->assertSame('short', $page->sections()->where('key', 'about')->first()->data['collage']);

        $html = $this->get('/private-tours')->assertOk()->getContent();
        $this->assertStringContainsString('lg:!min-h-[646px]', $html);
        $this->assertStringContainsString('--sec-h: 881px', $html);
        $this->assertStringContainsString('--photo-h: 500px', $html);
    }

    public function test_the_gallery_is_the_scrolling_strip_with_two_sets(): void
    {
        $html = $this->get('/private-tours')->assertOk()->getContent();

        $this->assertStringContainsString('marquee-track', $html);
        $this->assertSame(2, substr_count($html, 'marquee-set'));
    }

    public function test_phone_layout_hides_two_sections_and_swipes_three_rows(): void
    {
        $page = Page::where('slug', 'private-tours')->first();
        $data = fn (string $key) => $page->sections()->where('key', $key)->first()->data;

        // Hidden below 768px.
        $this->assertTrue($data('trust')['hide_on_mobile']);
        $this->assertTrue($data('about')['hide_on_mobile']);
        $this->assertTrue($data('why')['hide_text_on_mobile']);

        // Swipeable rows, not stacked lists.
        $this->assertArrayNotHasKey('stack_on_phone', $data('journeys'));
        $this->assertArrayNotHasKey('stack_on_phone', $data('reviews'));
        $this->assertTrue($data('why')['phone_carousel']);
        $this->assertTrue($data('closing')['one_line_on_phone']);

        $html = $this->get('/private-tours')->assertOk()->getContent();
        $this->assertStringContainsString('max-md:hidden', $html);
    }
}
