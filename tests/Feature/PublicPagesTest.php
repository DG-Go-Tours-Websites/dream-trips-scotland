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
