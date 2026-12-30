<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Media;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Share tags: a 1.91:1 JPEG with its size and description, and the right og:type. */
class SocialTagsTest extends TestCase
{
    use RefreshDatabase;

    private function image(int $width = 1200, int $height = 675): Media
    {
        Storage::fake('public');
        $directory = 'media/test-image-abc';
        Storage::disk('public')->makeDirectory($directory);
        $canvas = imagecreatetruecolor($width, $height);
        imagefilledrectangle($canvas, 0, 0, $width, $height, imagecolorallocate($canvas, 10, 90, 160));
        imagewebp($canvas, Storage::disk('public')->path("{$directory}/{$width}.webp"));

        return Media::create(['source' => 'test/image', 'directory' => $directory, 'width' => $width, 'height' => $height, 'variants' => [$width], 'alt' => 'Castle on a loch']);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_a_page_shares_a_jpeg_cropped_to_the_share_card_shape_with_its_size_and_description(): void
    {
        $media = $this->image();
        Page::create(['slug' => 'sharing', 'title' => 'Sharing', 'seo_title' => 'Sharing', 'social_media_id' => $media->id]);

        $html = $this->get('/sharing')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#<meta property="og:image" content="[^"]+/media/test-image-abc/social\.jpg\?v=\d+">#', $html);
        $this->assertStringContainsString('<meta property="og:image:type" content="image/jpeg">', $html);
        $this->assertStringContainsString('<meta property="og:image:width" content="1200">', $html);
        $this->assertStringContainsString('<meta property="og:image:height" content="628">', $html);
        $this->assertStringContainsString('<meta property="og:image:alt" content="Castle on a loch">', $html);
        $this->assertMatchesRegularExpression('#<meta name="twitter:image" content="[^"]+social\.jpg#', $html);
        $this->assertStringContainsString('<meta name="twitter:image:alt" content="Castle on a loch">', $html);

        $file = Storage::disk('public')->path('media/test-image-abc/social.jpg');
        $this->assertSame([1200, 628], array_slice(getimagesize($file), 0, 2));
        $this->assertSame('image/jpeg', getimagesize($file)['mime']);
    }

    public function test_a_small_image_is_not_enlarged_and_a_missing_alt_falls_back_to_the_page_title(): void
    {
        $media = $this->image(600, 600);
        $media->update(['alt' => '']);
        Page::create(['slug' => 'small', 'title' => 'Small', 'seo_title' => 'A small picture', 'social_media_id' => $media->id]);

        $html = $this->get('/small')->getContent();

        $this->assertStringContainsString('<meta property="og:image:width" content="600">', $html);
        $this->assertStringContainsString('<meta property="og:image:height" content="314">', $html);
        $this->assertStringContainsString('<meta property="og:image:alt" content="A small picture">', $html);
    }

    public function test_the_webp_is_used_when_the_jpeg_cannot_be_made(): void
    {
        $media = $this->image();
        Storage::disk('public')->delete('media/test-image-abc/1200.webp'); // nothing to crop from
        Page::create(['slug' => 'broken', 'title' => 'Broken', 'seo_title' => 'Broken', 'social_media_id' => $media->id]);

        $html = $this->get('/broken')->assertOk()->getContent();

        $this->assertStringContainsString('1200.webp', $html);
        $this->assertStringNotContainsString('og:image:width', $html);
    }

    public function test_articles_are_marked_as_articles_and_pages_as_websites(): void
    {
        Page::create(['slug' => 'plain', 'title' => 'Plain', 'seo_title' => 'Plain']);
        Article::create(['slug' => 'a-story', 'title' => 'A story', 'excerpt' => 'Short.', 'body' => '<p>Text</p>', 'is_published' => true, 'published_on' => now()->subDay()]);

        $this->get('/plain')->assertSee('<meta property="og:type" content="website">', false);
        $this->get('/a-story')->assertOk()->assertSee('<meta property="og:type" content="article">', false);
    }

    public function test_group_and_luxury_descriptions_fit_a_search_result(): void
    {
        foreach (['37-group-tours', '38-luxury-tours'] as $file) {
            $page = collect((require database_path("seeders/pages/{$file}.php"))(fn () => 0))->first();
            $this->assertLessThanOrEqual(160, mb_strlen($page['meta_description']), $file);
        }
    }
}
