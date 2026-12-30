<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ItineraryDay;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Heading levels, H1 wording and day photo descriptions from the on-page SEO review. */
class HeadingTidyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_the_article_texts_use_h2_not_h3_and_the_page_keeps_the_smaller_size(): void
    {
        foreach (glob(database_path('seeders/data/content/*.html')) as $file) {
            $this->assertStringNotContainsString('<h3', file_get_contents($file), basename($file));
        }

        Article::create(['slug' => 'a-story', 'title' => 'A story', 'excerpt' => 'Short.', 'body' => '<h2>Part one</h2><p>Text</p>', 'is_published' => true, 'published_on' => now()->subDay()]);
        $this->get('/a-story')->assertOk()->assertSee('prose-site prose-article', false);
    }

    public function test_the_migration_moves_old_article_headings_up_and_keeps_staff_edits(): void
    {
        $old = Article::create(['slug' => 'old', 'title' => 'Old', 'excerpt' => 'x', 'body' => '<h3 class="a">One</h3><p>t</p><h3>Two</h3>', 'is_published' => true, 'published_on' => now()]);
        $mixed = Article::create(['slug' => 'mixed', 'title' => 'Mixed', 'excerpt' => 'x', 'body' => '<h2>Top</h2><h3>Sub</h3>', 'is_published' => true, 'published_on' => now()]);
        $page = Page::create(['slug' => 'luxury-tours', 'title' => 'Luxury', 'seo_title' => 'Luxury']);
        $page->sections()->create(['key' => 'hero', 'sort_order' => 1, 'is_active' => true, 'data' => ['heading' => 'Luxury', 'highlight' => 'Discerning Traveler.']]);
        $faq = Page::create(['slug' => 'faqs', 'title' => 'FAQs', 'seo_title' => 'FAQs']);
        $faq->sections()->create(['key' => 'hero', 'sort_order' => 1, 'is_active' => true, 'data' => ['heading' => 'Our own words', 'highlight' => 'Answered']]);

        (require database_path('migrations/2026_12_30_000015_heading_and_article_tidy.php'))->up();

        $this->assertSame('<h2 class="a">One</h2><p>t</p><h2>Two</h2>', $old->fresh()->body);
        $this->assertSame('<h2>Top</h2><h3>Sub</h3>', $mixed->fresh()->body);
        $this->assertSame('Discerning Traveler', $page->sections()->first()->data['highlight']);
        $this->assertSame('Our own words', $faq->sections()->first()->data['heading']);
    }

    public function test_the_four_h1_texts_are_tidy_in_the_page_definitions(): void
    {
        $pick = fn (string $file, string $slug) => (require database_path("seeders/pages/{$file}.php"))(fn () => 0)[$slug]['sections'];

        $this->assertSame('Discerning Traveler', $pick('38-luxury-tours', 'luxury-tours')['hero']['highlight']);
        $this->assertSame('Crafted for You', $pick('39-private-tours', 'private-tours')['hero']['highlight']);
        $this->assertSame('Tapadh leat (Thank You)', $pick('30-groups-and-help', 'thank-you')['thank_you']['heading']);
        $this->assertSame('Your Scotland Tour Questions,', $pick('30-groups-and-help', 'faqs')['hero']['heading']);
    }

    public function test_package_day_photos_say_where_and_which_day(): void
    {
        $package = Package::create(['slug' => 'test-loop', 'title' => 'Test Loop', 'is_published' => true, 'days' => 2]);
        $photo = fn (string $alt) => Media::create(['source' => 'test/'.$alt, 'directory' => 'media/'.md5($alt), 'width' => 800, 'height' => 450, 'variants' => [800], 'alt' => $alt]);
        $glencoe = $photo('Glencoe');
        $glasgow = $photo('Glasgow');
        ItineraryDay::create(['package_id' => $package->id, 'sort_order' => 1, 'title' => 'Day 1 Fort William', 'body' => 'x', 'media_ids' => [$glencoe->id]]);
        ItineraryDay::create(['package_id' => $package->id, 'sort_order' => 2, 'title' => 'Day 2 Glasgow', 'body' => 'x', 'media_ids' => [$glasgow->id]]);

        $html = $this->get('/package/test-loop')->assertOk()->getContent();

        $this->assertStringContainsString('alt="Glencoe, Day 1 Fort William"', $html);
        $this->assertStringContainsString('alt="Day 2 Glasgow, Test Loop"', $html);
    }
}
