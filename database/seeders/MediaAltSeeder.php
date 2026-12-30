<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

/**
 * Gives images that have no description (or only a filename-style one such as "Screenshot" or "4") a short
 * description of what they show (data/media-alts.json, keyed by the image's source). An alt text staff have
 * written is never replaced. Also used by the add_missing_image_alt_text migration.
 */
class MediaAltSeeder extends Seeder
{
    public function run(): void
    {
        self::apply();
    }

    /** Returns how many images were updated. */
    public static function apply(): int
    {
        $alts = json_decode(file_get_contents(database_path('seeders/data/media-alts.json')), true);
        $count = 0;

        foreach ($alts as $source => $alt) {
            $media = Media::where('source', $source)->first();
            if ($media && self::weak($media->alt)) {
                $media->update(['alt' => $alt]);
                $count++;
            }
        }

        return $count;
    }

    private static function weak(?string $alt): bool
    {
        $alt = trim((string) $alt);

        return $alt === '' || (bool) preg_match('/^(screenshot|untitled|img|image|photo)\b/i', $alt) || ctype_digit($alt);
    }
}
