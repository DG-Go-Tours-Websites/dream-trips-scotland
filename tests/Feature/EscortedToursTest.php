<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EscortedToursTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // The real definition, with no images (so no image processing) and the pages it needs to read from.
        $definition = (require database_path('seeders/pages/36-escorted-tours.php'))(fn () => 0)['escorted-tours'];
        $sections = $definition['sections'];
        unset($definition['sections']);

        $page = Page::create(['slug' => 'escorted-tours'] + $definition);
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

    public function test_the_escorted_tours_page_is_served_with_its_sections_in_order(): void
    {
        $html = $this->get('/escorted-tours')->assertOk()->getContent();

        $order = ['Sit Back, Relax, Discover Scotland', 'Trusted by Travelers', 'Most Trusted Escorted Tour Specialists', 'Our Most Popular Escorted Tours', 'Want an Escorted Tour Just for You?', 'Discover Scotland the Stress-Free Way', 'How We Make Travel Effortless', 'What Our Guests Say', 'Frequently Asked Question', 'Let Us Handle the Rest'];
        $last = -1;
        foreach ($order as $text) {
            $at = strpos($html, $text);
            $this->assertNotFalse($at, "Missing: $text");
            $this->assertGreaterThan($last, $at, "Out of order: $text");
            $last = $at;
        }
    }

    public function test_on_a_phone_the_trust_strip_and_about_section_are_hidden_and_three_rows_are_carousels(): void
    {
        $page = Page::where('slug', 'escorted-tours')->first();
        $this->assertTrue($page->sections()->where('key', 'trust')->first()->data['hide_on_mobile']);
        $this->assertTrue($page->sections()->where('key', 'about')->first()->data['hide_on_mobile']);

        $html = $this->get('/escorted-tours')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<section[^>]*max-md:hidden[^>]*aria-label="Why travel with us"/', $html);
        $this->assertStringContainsString('aria-label="Guided journeys"', $html);
        $this->assertStringContainsString('aria-label="Why choose us"', $html);
        $this->assertStringContainsString('aria-label="Guest reviews"', $html);
        $this->assertStringContainsString('max-md:w-[85%]', $html);
        $this->assertStringNotContainsString('max-md:flex-col', $html);
    }

    public function test_it_uses_the_landing_header_without_a_menu(): void
    {
        $html = $this->get('/escorted-tours')->assertOk()->getContent();

        $this->assertStringNotContainsString('id="site-menu"', $html);
        $this->assertStringContainsString('Start Your Adventure', $html);
    }

    public function test_the_trust_strip_is_present_and_the_survey_card_has_its_own_title(): void
    {
        $this->get('/escorted-tours')->assertOk()
            ->assertSee('Safety First')
            ->assertSee('Customer Support');

        $hero = Page::where('slug', 'escorted-tours')->first()->sections()->where('key', 'hero')->first();
        $this->assertSame('Begin Your Scotland Journey Today', $hero->data['quiz_heading']);
    }
}
