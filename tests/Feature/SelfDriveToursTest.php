<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SelfDriveToursTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // The real definition, with no images (so no image processing) and the pages it needs to read from.
        $definition = (require database_path('seeders/pages/42-self-drive-tours.php'))(fn () => 0)['self-drive-tours'];
        $sections = $definition['sections'];
        unset($definition['sections']);

        $page = Page::create(['slug' => 'self-drive-tours'] + $definition);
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

    public function test_the_self_drive_tours_page_is_served_with_its_sections_in_order(): void
    {
        $html = $this->get('/self-drive-tours')->assertOk()->getContent();

        $order = ['Take the Wheel, Discover Scotland', 'Loved by Road Trippers', 'Planned by Experts, Driven by You', 'Our Most Popular Self-Drive Tours', 'Scotland Road Trips at Your Own Pace', 'Ready to Plan Your Perfect Self-Drive Tour?', 'Simple Secure Payments No Worries Ever', 'How We Make Your Road Trip Effortless', 'Discover the Best of Scotland', 'What Our Travelers Say', 'Frequently Asked Questions', 'Drive, Explore, Remember: Let Us Plan the Rest'];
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
        $this->get('/self-drive-tours')->assertOk()->assertSee('Start Your Adventure')->assertDontSee('id="site-menu"', false);
    }

    public function test_it_lists_the_nine_self_drive_packages_and_keeps_its_own_wording(): void
    {
        $page = Page::where('slug', 'self-drive-tours')->first();
        $packages = $page->sections()->where('key', 'packages')->first()->data['packages'];

        $this->assertCount(9, $packages);
        $this->assertSame('outlander-scotland-adventure', $packages[0]);
        $this->assertSame('scotlands-iconic-landscapes', $packages[8]);
        $this->assertSame(['Free GPS', 'Customised Itinerary', '7 Days Customer Support'], $page->sections()->where('key', 'packages')->first()->data['perks']);
    }

    public function test_the_questions_and_reviewers_are_this_pages_own(): void
    {
        $this->get('/self-drive-tours')->assertOk()
            ->assertSee('What makes DreamTrips Scotland different from other self-drive tour companies?')
            ->assertSee('Is it safe and easy to drive in Scotland?')
            ->assertSee('Sarah L.')
            ->assertSee('James D.')
            ->assertSee('Emily S.');
    }

    public function test_the_phone_layout_hides_two_sections_and_turns_the_rows_into_carousels(): void
    {
        $page = Page::where('slug', 'self-drive-tours')->first();
        $data = fn (string $key) => $page->sections()->where('key', $key)->first()->data;

        $this->assertTrue($data('trust')['hide_on_mobile']);
        $this->assertTrue($data('about')['hide_on_mobile']);
        $this->assertTrue($data('why')['hide_text_on_mobile']);
        $this->assertTrue($data('closing')['one_line_on_phone']);
        foreach (['journeys', 'why', 'reviews'] as $key) {
            $this->assertArrayNotHasKey('stack_on_phone', $data($key));
        }
    }

    public function test_it_is_served_directly_and_does_not_redirect_to_the_self_drive_page(): void
    {
        $this->get('/self-drive-tours')->assertOk();
        $this->assertStringNotContainsString("'self-drive-tours'", file_get_contents(config_path('redirects.php')));
    }
}
