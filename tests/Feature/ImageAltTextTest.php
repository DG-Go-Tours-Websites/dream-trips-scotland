<?php

namespace Tests\Feature;

use App\Models\Media;
use Database\Seeders\MediaAltSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Photos have a description; only icons and images that repeat the text beside them stay empty. */
class ImageAltTextTest extends TestCase
{
    use RefreshDatabase;

    private function media(string $source, string $alt): Media
    {
        return Media::create(['source' => $source, 'directory' => 'media/'.md5($source), 'width' => 800, 'height' => 450, 'variants' => [800], 'alt' => $alt]);
    }

    public function test_empty_and_filename_style_alt_text_is_filled_in_and_staff_text_is_kept(): void
    {
        $empty = $this->media('2026/05/scotland-2-1', '');
        $screenshot = $this->media('2025/06/screenshot-2025-06-11-183502', 'Screenshot');
        $number = $this->media('2025/05/4-1', '4');
        $staff = $this->media('2026/06/scotland-3', 'Skyline of the Cairngorms');

        $this->assertSame(3, MediaAltSeeder::apply());

        $this->assertSame('Map of Scotland in saltire blue and white', $empty->fresh()->alt);
        $this->assertSame('Day 2 The Borders: History in Stone & Stitch', $screenshot->fresh()->alt);
        $this->assertSame('Route map of the Best of Scotland at Leisure itinerary', $number->fresh()->alt);
        $this->assertSame('Skyline of the Cairngorms', $staff->fresh()->alt);
        $this->assertSame(0, MediaAltSeeder::apply()); // a second run changes nothing
    }

    public function test_the_descriptions_are_short_and_readable(): void
    {
        $alts = json_decode(file_get_contents(database_path('seeders/data/media-alts.json')), true);

        $this->assertGreaterThanOrEqual(35, count($alts));
        foreach ($alts as $source => $alt) {
            $this->assertNotSame('', trim($alt), $source);
            $this->assertLessThanOrEqual(125, mb_strlen($alt), $source);
            $this->assertStringContainsString(' ', $alt, $source);
            $this->assertDoesNotMatchRegularExpression('/\.(jpe?g|png|webp)$/i', $alt, $source);
        }
    }

    public function test_photo_templates_no_longer_force_an_empty_alt(): void
    {
        foreach (['pages/package', 'sections/benefits', 'sections/cta', 'sections/customer-reviews', 'sections/group-reviews', 'sections/guides', 'sections/hero', 'sections/included', 'sections/ready', 'sections/testimonials'] as $view) {
            $this->assertStringNotContainsString('alt=""', file_get_contents(resource_path("views/{$view}.blade.php")), $view);
        }
    }
}
