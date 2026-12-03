<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Page;
use App\Models\Setting;
use App\Models\TourType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        Setting::create(['key' => 'legal_name', 'value' => 'Example Legal Ltd']);
        Setting::create(['key' => 'address', 'value' => '1 Example Street']);
    }

    public function test_a_text_page_fills_in_company_details_from_settings(): void
    {
        Page::create([
            'slug' => 'privacy-policy', 'title' => 'Privacy Policy', 'seo_title' => 'Privacy title',
            'body' => '<p>{company}, {address}</p>',
        ]);

        $this->get('/privacy-policy')
            ->assertOk()
            ->assertSee('<title>Privacy title</title>', false)
            ->assertSee('<p>Example Legal Ltd, 1 Example Street</p>', false);
    }

    public function test_a_section_can_reuse_wording_from_another_page_and_override_part_of_it(): void
    {
        Page::create(['slug' => 'shared', 'title' => 'Shared'])->sections()->create([
            'key' => 'custom_cta',
            'data' => ['type' => 'custom-cta', 'eyebrow' => 'Shared eyebrow', 'heading' => 'Shared heading', 'text' => 'Shared text', 'trust' => [], 'button' => 'Ask'],
        ]);
        Page::create(['slug' => 'self-drive', 'title' => 'Self Drive'])->sections()->create([
            'key' => 'custom_cta',
            'data' => ['shared' => 'shared.custom_cta', 'heading' => 'Own heading'],
        ]);

        $this->get('/self-drive')->assertOk()->assertSee('Own heading')->assertSee('Shared text')->assertDontSee('Shared heading');
    }

    public function test_a_section_can_be_switched_off_or_hidden_on_phones(): void
    {
        $page = Page::create(['slug' => 'self-drive', 'title' => 'Self Drive']);
        $cta = fn (string $heading) => ['type' => 'custom-cta', 'eyebrow' => 'Eyebrow', 'heading' => $heading, 'text' => 'Text', 'trust' => [], 'button' => 'Ask'];
        $page->sections()->create(['key' => 'a', 'sort_order' => 1, 'data' => $cta('Always shown')]);
        $page->sections()->create(['key' => 'b', 'sort_order' => 2, 'data' => $cta('Off section'), 'is_active' => false]);
        $page->sections()->create(['key' => 'c', 'sort_order' => 3, 'data' => ['hide_on_mobile' => true] + $cta('Not on phones')]);

        $html = $this->get('/self-drive')->assertOk()->assertSee('Always shown')->assertDontSee('Off section')->assertSee('Not on phones')->getContent();

        // Only the flagged section is wrapped so that it disappears below 640px.
        $this->assertSame(1, substr_count($html, '<div class="hidden sm:block">'));
        $this->assertGreaterThan(strpos($html, '<div class="hidden sm:block">'), strpos($html, 'Not on phones'));
        $this->assertLessThan(strpos($html, '<div class="hidden sm:block">'), strpos($html, 'Always shown'));
    }

    public function test_the_booking_steps_are_numbered_cards_in_a_swipeable_row_on_every_page(): void
    {
        $steps = ['eyebrow' => 'Easy Steps', 'heading' => 'Three steps', 'text' => 'Text', 'button' => 'Go', 'items' => [
            ['icon' => 'step-quote', 'title' => 'Step one', 'text' => 'One'],
            ['icon' => 'step-itinerary', 'title' => 'Step two', 'text' => 'Two'],
            ['icon' => 'step-travel', 'title' => 'Step three', 'text' => 'Three'],
        ]];
        Page::create(['slug' => 'shared', 'title' => 'Shared'])->sections()->create(['key' => 'steps', 'data' => $steps]);
        foreach (['self-drive', 'private-escorted', 'about-us'] as $slug) {
            Page::create(['slug' => $slug, 'title' => $slug])->sections()->create(['key' => 'steps', 'data' => ['shared' => 'shared.steps']]);
        }

        foreach (['self-drive', 'private-escorted', 'about-us'] as $slug) {
            $html = $this->get("/{$slug}")->assertOk()->assertSee('Step three')->assertSee('aria-label="How to book"', false)->getContent();
            // Each card is 25px short of the row's width on phones, so the next one peeks in; the number is in the corner.
            $this->assertSame(3, substr_count($html, 'w-[calc(100%-35px)]'));
            $this->assertStringContainsString('rounded-br-full', $html);
        }
    }

    public function test_a_text_page_with_a_photo_opening_shows_its_text_after_it_and_one_without_keeps_the_plain_band(): void
    {
        Page::create(['slug' => 'terms-and-conditions', 'title' => 'Terms and Conditions', 'body' => '<h2>1. Explanation of Terms</h2>'])
            ->sections()->create(['key' => 'hero', 'sort_order' => 1, 'data' => ['badge' => 'Before You Book', 'heading' => 'Terms and', 'highlight' => 'Conditions', 'text' => 'Please read.', 'panel' => 'none']]);
        Page::create(['slug' => 'privacy-policy', 'title' => 'Privacy Policy', 'body' => '<h2>1. What we collect</h2>']);

        $terms = $this->get('/terms-and-conditions')->assertOk()->assertSee('Before You Book')->assertSee('Explanation of Terms')->assertDontSee('pattern-lattice')->getContent();
        $this->assertSame(1, substr_count($terms, '<h1'));
        $this->assertLessThan(strpos($terms, 'Explanation of Terms'), strpos($terms, 'Before You Book'));

        // No photo opening: the plain title band and the text, as before.
        $this->get('/privacy-policy')->assertOk()->assertSee('pattern-lattice')->assertSee('What we collect');
    }

    public function test_a_package_page_suggests_other_packages_of_the_same_category_only(): void
    {
        $drive = TourType::create(['name' => 'Self Drive', 'slug' => 'self-drive', 'is_active' => true, 'packages_heading' => 'Self Drive']);
        $coach = TourType::create(['name' => 'Coach Tours', 'slug' => 'coach-tours', 'is_active' => true, 'packages_heading' => 'Coach Tours']);
        $make = fn (string $title, ?TourType $type, bool $published = true) => Package::create([
            'title' => $title, 'slug' => str($title)->slug()->toString(), 'tour_type_id' => $type?->id, 'is_published' => $published, 'price' => 999,
        ]);
        $current = $make('Highland Drive', $drive);
        $make('Island Drive', $drive);
        $make('Coast Drive', $drive);
        $make('Secret Drive', $drive, published: false);
        $make('Castle Coach', $coach);
        $loner = $make('Lone Package', null);

        $this->get('/package/highland-drive')->assertOk()
            ->assertSee('You Might Also Like')
            ->assertSee('Island Drive')->assertSee('Coast Drive')
            ->assertDontSee('Castle Coach')->assertDontSee('Secret Drive')
            ->assertSee('View all Self Drive packages');

        // The package itself is not suggested: its title appears in the heading and breadcrumbs only.
        $html = $this->get('/package/highland-drive')->getContent();
        $block = substr($html, strpos($html, 'id="related-heading"'));
        $this->assertStringNotContainsString('/package/highland-drive', substr($block, 0, strpos($block, '</section>')));

        // No category: no section at all.
        $this->get('/package/lone-package')->assertOk()->assertDontSee('You Might Also Like');
    }

    public function test_long_titles_lose_the_brand_ending_so_search_results_show_the_keywords(): void
    {
        Setting::create(['key' => 'brand_name', 'value' => 'Dream Trips Scotland']);
        Page::create(['slug' => 'short', 'title' => 'Short', 'seo_title' => 'Scotland Tour FAQs | Dream Trips Scotland', 'body' => '<p>x</p>']);
        Page::create(['slug' => 'long', 'title' => 'Long', 'seo_title' => 'A Very Long Title About Castles, Lochs and Highlands Tours | Dream Trips Scotland', 'body' => '<p>x</p>']);

        $this->get('/short')->assertSee('<title>Scotland Tour FAQs | Dream Trips Scotland</title>', false);
        $this->get('/long')->assertSee('<title>A Very Long Title About Castles, Lochs and Highlands Tours</title>', false);
    }

    public function test_articles_describe_themselves_to_search_engines_and_the_old_ireland_addresses_redirect(): void
    {
        Article::create(['slug' => 'best-castles-in-scotland', 'title' => 'The Best Castles in Scotland', 'excerpt' => 'Castles.', 'body' => '<p>Castles.</p>', 'is_published' => true, 'published_on' => '2024-10-22']);

        $this->get('/best-castles-in-scotland')->assertOk()
            ->assertSee('"@type":"BlogPosting"', false)->assertSee('"headline":"The Best Castles in Scotland"', false)
            ->assertSee('"datePublished":"2024-10-22"', false);
        $this->get('/the-10-best-ways-to-explore-ireland-like-a-local')->assertStatus(301)->assertRedirect('/best-castles-in-scotland');
        $this->get('/breathtaking-road-trip-routes-to-explore-across-ireland')->assertStatus(301)->assertRedirect('/top-10-must-see-destinations-in-scotland');
    }

    public function test_the_home_page_names_the_website_for_search_engines(): void
    {
        Page::create(['slug' => 'home', 'title' => 'Home']);

        $this->get('/')->assertSee('"@type":"WebSite"', false);
        $this->get('/home-not-here')->assertDontSee('"@type":"WebSite"', false);
    }

    public function test_pages_that_only_hold_wording_are_not_public(): void
    {
        Page::create(['slug' => 'shared', 'title' => 'Shared']);
        Page::create(['slug' => 'package-template', 'title' => 'Template']);

        $this->get('/shared')->assertNotFound();
        $this->get('/package-template')->assertNotFound();
    }

    public function test_old_addresses_redirect_and_unknown_ones_show_the_404_page(): void
    {
        $this->get('/self-drive-honeymoon')->assertMovedPermanently()->assertRedirect('/self-drive');
        $this->get('/no-such-page')->assertNotFound()->assertSee('Page not found');
        $this->get('/no/such/page')->assertNotFound()->assertSee('Page not found');
    }

    public function test_an_article_is_shown_at_its_own_address_only_when_published(): void
    {
        $article = Article::create(['slug' => 'castles', 'title' => 'Castle guide', 'body' => '<h3>Stirling</h3>']);

        $this->get('/castles')->assertOk()->assertSee('Castle guide')->assertSee('<h3>Stirling</h3>', false);

        $article->update(['is_published' => false]);

        $this->get('/castles')->assertNotFound();
    }

    public function test_the_package_list_filters_by_tour_type_and_destination(): void
    {
        $selfDrive = TourType::create(['slug' => 'self-drive', 'name' => 'Self Drive', 'packages_heading' => 'Self Drive']);
        $coach = TourType::create(['slug' => 'coach-tours', 'name' => 'Coach Tours', 'packages_heading' => 'Coach']);
        $scotland = Destination::create(['slug' => 'scotland', 'name' => 'Scotland']);
        $britain = Destination::create(['slug' => 'britain', 'name' => 'Britain']);
        $this->package('Highland Drive', $selfDrive, $scotland);
        $this->package('Glen Coach', $coach, $scotland);
        $this->package('Castle Coach', $coach, $britain);
        $this->package('Hidden Coach', $coach, $scotland, ['is_published' => false]);

        $this->get('/packages')->assertOk()->assertSee('Highland Drive')->assertSee('Castle Coach')->assertDontSee('Hidden Coach');
        $this->get('/packages?type=coach-tours&destination=scotland')
            ->assertSee('Glen Coach')->assertDontSee('Highland Drive')->assertDontSee('Castle Coach');
        $this->get('/packages?type=nonsense')->assertOk()->assertSee('Highland Drive');
    }

    public function test_a_package_page_shows_the_saving_in_dollars_and_names_itself_on_the_form(): void
    {
        $package = $this->package('Glen Coach', attributes: ['price' => 4695, 'regular_price' => 5499]);
        $package->itineraryDays()->create(['title' => 'Day 1 Arrival', 'body' => 'Welcome.']);

        $this->get('/package/glen-coach')
            ->assertOk()
            ->assertSee('$804')
            ->assertSee('Day 1 Arrival')
            ->assertSee('name="package_id" value="'.$package->id.'"', false)
            ->assertSee('name="consent" value="1" required', false);

        $package->update(['is_published' => false]);

        $this->get('/package/glen-coach')->assertNotFound();
    }

    public function test_the_mega_menus_come_from_the_shared_menu_block(): void
    {
        $this->package('Glen Coach');
        $this->package('Hidden Coach', attributes: ['is_published' => false]);
        Page::create(['slug' => 'home', 'title' => 'Home']);
        Page::create(['slug' => 'shared', 'title' => 'Shared'])->sections()->create(['key' => 'menu', 'data' => [
            'coach' => [
                'heading' => 'More tours',
                'items' => [['title' => 'Highland Tours', 'url' => '/highland', 'image' => null, 'text' => 'Lochs and glens']],
                'packages' => [['slug' => 'glen-coach', 'label' => 'Glen Coach Special'], ['slug' => 'hidden-coach', 'label' => 'x'], ['slug' => 'no-such-package', 'label' => 'y']],
            ],
            'about' => ['items' => [['title' => 'Our Story', 'url' => '/story', 'image' => null, 'text' => 'Who we are']]],
        ]]);

        $this->get('/')
            ->assertSee('Highland Tours')->assertSee('Lochs and glens')->assertSee('/highland', false)
            ->assertSee('Our Story')->assertSee('More tours')
            ->assertSee('/package/glen-coach', false)->assertSee('Glen Coach Special')
            ->assertDontSee('hidden-coach')->assertDontSee('no-such-package');
        $this->get('/shared')->assertNotFound();
    }

    public function test_the_phone_menu_has_the_buttons_the_main_links_and_a_coach_tours_dropdown_of_two_pages(): void
    {
        Page::create(['slug' => 'home', 'title' => 'Home']);
        Page::create(['slug' => 'shared', 'title' => 'Shared'])->sections()->create(['key' => 'menu', 'data' => [
            'coach' => ['heading' => 'More', 'items' => [
                ['title' => 'Scotland Tours', 'url' => '/scotland-tour', 'image' => null, 'text' => ''],
                ['title' => 'Scotland and Ireland Tours', 'url' => '/scotland-and-ireland', 'image' => null, 'text' => ''],
            ]],
            'about' => ['items' => [['title' => 'Our Story', 'url' => '/story', 'image' => null, 'text' => '']]],
        ]]);

        $html = $this->get('/')->assertOk()->getContent();
        $panel = substr($html, strpos($html, 'id="mobile-menu"'));
        $panel = substr($panel, 0, strpos($panel, '</header>'));

        foreach (['Free Quote', 'Call Us', 'Home', 'Self Drive', 'Chauffeur Driven', 'Coach Tours', 'About Us', 'View all Coach Tours', 'FAQs', 'Contact Us'] as $text) {
            $this->assertStringContainsString($text, $panel, $text);
        }
        // The two coach pages, Scotland and Ireland first.
        $this->assertLessThan(strpos($panel, 'Scotland Tours'), strpos($panel, 'Scotland and Ireland Tours'));
        // Contact details are the company's own, from the settings.
        $this->assertStringContainsString('tel:', $panel);
    }

    public function test_the_header_still_works_when_the_menu_block_is_missing(): void
    {
        Page::create(['slug' => 'home', 'title' => 'Home']);

        $this->get('/')->assertOk()->assertSee('Coach Tours')->assertSee('About Us');
    }

    public function test_structured_data_describes_the_company_package_and_trail(): void
    {
        $package = $this->package('Glen Coach', attributes: ['price' => 999]);
        $package->itineraryDays()->create(['title' => 'Day 1 Arrival']);
        $package->faqs()->create(['question' => 'Why?', 'answer' => 'Because </script>']);

        preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $this->get('/package/glen-coach')->getContent(), $matches);
        $blocks = array_map(fn ($json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR), $matches[1]);

        $this->assertEqualsCanonicalizing(['TravelAgency', 'BreadcrumbList', 'TouristTrip', 'FAQPage'], array_column($blocks, '@type'));
        foreach ($blocks as $block) {
            $this->assertSame('https://schema.org', $block['@context']);
        }
        $byType = array_column($blocks, null, '@type');
        $this->assertSame(999, $byType['TouristTrip']['offers']['price']);
        $this->assertSame(['Home', 'Tour Packages', 'Glen Coach'], array_column($byType['BreadcrumbList']['itemListElement'], 'name'));
        $this->assertSame('Because </script>', $byType['FAQPage']['mainEntity'][0]['acceptedAnswer']['text']);
    }

    public function test_sitemap_lists_only_public_indexable_addresses(): void
    {
        Page::create(['slug' => 'home', 'title' => 'Home']);
        Page::create(['slug' => 'about-us', 'title' => 'About']);
        Page::create(['slug' => 'thank-you', 'title' => 'Thanks', 'noindex' => true]);
        Page::create(['slug' => 'shared', 'title' => 'Shared']);
        $this->package('Glen Coach');
        $this->package('Hidden Coach', attributes: ['is_published' => false]);
        Article::create(['slug' => 'castles', 'title' => 'Castle guide']);

        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $xml = simplexml_load_string($response->getContent());
        $paths = [];
        foreach ($xml->url as $url) {
            $paths[] = parse_url((string) $url->loc, PHP_URL_PATH) ?: '/';
        }

        $this->assertEqualsCanonicalizing(['/', '/about-us', '/package/glen-coach', '/castles'], $paths);
    }

    public function test_robots_file_blocks_private_addresses_and_names_the_sitemap(): void
    {
        $this->get('/robots.txt')->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Disallow: /thank-you')
            ->assertSee('Sitemap: '.url('sitemap.xml'));
    }

    private function package(string $title, ?TourType $type = null, ?Destination $destination = null, array $attributes = []): Package
    {
        return Package::create($attributes + [
            'title' => $title, 'slug' => str($title)->slug()->value(),
            'tour_type_id' => $type?->id, 'destination_id' => $destination?->id,
        ]);
    }
}
