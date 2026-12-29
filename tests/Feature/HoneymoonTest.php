<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HoneymoonTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // The real definition, with no images (so no image processing) and the pages it needs to read from.
        $definition = (require database_path('seeders/pages/41-honeymoon.php'))(fn () => 0)['honeymoon'];
        $sections = $definition['sections'];
        unset($definition['sections']);

        $page = Page::create(['slug' => 'honeymoon'] + $definition);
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

    public function test_the_honeymoon_page_is_served_with_its_sections_in_order(): void
    {
        $html = $this->get('/honeymoon')->assertOk()->getContent();

        $order = ['Find Your Perfect Scotland', 'Your Scottish Honeymoon, Perfectly Curated for Two', 'Top Rated Honeymoon Tours', 'Looking for a Honeymoon Itinerary Made Just for You?', 'Simple, Secure Payments. No Worries Ever.', 'Why Couples Choose Dream Trips Scotland', 'How We Make Travel Effortless', 'Frequently Asked Questions', 'Discover the Best of Scotland', 'What Our Guests Say', 'Your Scottish Love Story Starts Here'];
        $last = -1;
        foreach ($order as $text) {
            $at = strpos($html, $text);
            $this->assertNotFalse($at, "Missing: $text");
            $this->assertGreaterThan($last, $at, "Out of order: $text");
            $last = $at;
        }
    }

    public function test_it_is_a_real_page_with_the_landing_header_and_no_menu(): void
    {
        $this->get('/honeymoon')->assertOk()->assertSee('Start Your Adventure')->assertDontSee('id="site-menu"', false);
    }

    public function test_the_copied_sections_take_the_old_pages_heights_and_phone_stacking(): void
    {
        $page = Page::where('slug', 'honeymoon')->first();
        $data = fn (string $key) => $page->sections()->where('key', $key)->first()->data;

        $this->assertTrue($data('about')['wide']);
        $this->assertSame(726, $data('about')['min_h']);
        $this->assertSame(1050, $data('why')['min_h']);
        // Phone (below 768px): stats and About hidden, the Why description hidden, Why and reviews are swipeable rows, closing list on one line.
        $this->assertTrue($data('stats')['hide_on_mobile']);
        $this->assertTrue($data('about')['hide_on_mobile']);
        $this->assertTrue($data('why')['hide_text_on_mobile']);
        $this->assertArrayNotHasKey('stack_on_phone', $data('why'));
        $this->assertArrayNotHasKey('stack_on_phone', $data('reviews'));
        $this->assertTrue($data('closing')['one_line_on_phone']);

        $html = $this->get('/honeymoon')->assertOk()->getContent();
        $this->assertStringContainsString('--sec-h: 726px', $html);
        $this->assertStringContainsString('--sec-h: 1005px', $html);
    }

    public function test_the_questions_and_reviewers_are_the_old_pages(): void
    {
        $this->get('/honeymoon')->assertOk()
            ->assertSee('What makes Dream Trips Scotland different for honeymoons?')
            ->assertSee('How far in advance should I book my honeymoon?')
            ->assertSee('Sarah &amp; James M.', false)
            ->assertSee('Anniversary Celebration');
    }
}
