<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmallGroupToursTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // The real definition, with no images (so no image processing) and the pages it needs to read from.
        $definition = (require database_path('seeders/pages/35-small-group-tours.php'))(fn () => 0)['small-group-tours'];
        $sections = $definition['sections'];
        unset($definition['sections']);

        $page = Page::create(['slug' => 'small-group-tours'] + $definition);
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

    public function test_on_a_phone_the_stats_and_expert_section_are_hidden_and_three_rows_are_carousels(): void
    {
        $page = Page::where('slug', 'small-group-tours')->first();
        $this->assertTrue($page->sections()->where('key', 'stats')->first()->data['hide_on_mobile']);
        $this->assertTrue($page->sections()->where('key', 'about')->first()->data['hide_on_mobile']);

        $html = $this->get('/small-group-tours')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<section[^>]*max-md:hidden[^>]*aria-label="Our figures"/', $html);
        $this->assertStringContainsString('aria-label="Guided journeys"', $html);
        $this->assertStringContainsString('aria-label="Why choose us"', $html);
        $this->assertStringContainsString('aria-label="Guest reviews"', $html);
        $this->assertStringContainsString('max-md:w-[85%]', $html);
    }

    public function test_the_landing_page_is_served_with_its_own_sections(): void
    {
        $this->get('/small-group-tours')->assertOk()
            ->assertSee('Closer to Scotland, Fewer Crowds')
            ->assertSee('Our Most Popular Guided Journeys')
            ->assertSee('Top Rated Small Group Tours')
            ->assertSee('The Benefits of Traveling With Us')
            ->assertSee('Frequently Asked Questions')
            ->assertSee('What Our Guests Say');
    }

    public function test_it_uses_the_landing_header_without_the_menu(): void
    {
        $this->get('/small-group-tours')->assertOk()
            ->assertDontSee('id="site-menu"', false)
            ->assertSee('Start Your Adventure')
            ->assertSee('Save up to $1000 on unforgettable Scotland tours.');
    }

    public function test_switching_the_landing_section_off_brings_back_the_menu(): void
    {
        Page::where('slug', 'small-group-tours')->firstOrFail()->sections()->where('key', 'landing')->update(['is_active' => false]);

        $this->get('/small-group-tours')->assertOk()->assertSee('id="site-menu"', false);
    }

    public function test_the_old_group_redirect_does_not_take_over_the_address(): void
    {
        $this->get('/small-group-tours')->assertOk()->assertSee('Small Group Tours');
    }
}
