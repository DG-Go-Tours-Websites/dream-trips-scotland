<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourType;
use App\Services\MediaLibrary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * The 30 packages recovered from web-archive copies of the previous site
 * (database/seeders/data/packages.json). Prices and details must be checked before launch.
 */
class PackageSeeder extends Seeder
{
    /** Slugs used by the recovery script that differ from the tour type URL. */
    private const TYPE_SLUGS = ['chauffeur-driven' => 'private-escorted'];

    /** Photos whose file name gives a poor description. Keep in step with the 2026_12_28 migration. */
    private const ALT = [
        '2025/06/80730-edinburgh-castle-large-1-683fce21dbdcd' => 'Autumn view over Edinburgh’s rooftops to Edinburgh Castle',
        '2026/12/day-13-edinburgh-2-6b192890ce3dc' => 'Dugald Stewart Monument on Calton Hill above the Edinburgh skyline',
        '2026/12/day-7-dublin-2-69dc9b4201a95' => 'River Liffey and Ha’penny Bridge in Dublin at sunset',
        '2026/12/day-7-stirling-2-6b19546d6e84e' => 'Aerial view of the Wallace Monument near Stirling',
        '2026/12/day-2-epic-6b19288b4a33f' => 'The EPIC sign outside the museum entrance in Dublin',
        '2026/12/day-3-kilarney-national-park-6b19288bb6c82' => 'Still lake framed by autumn ferns in Killarney National Park',
    ];

    private MediaLibrary $media;

    public function run(MediaLibrary $media): void
    {
        foreach (File::json(database_path('seeders/data/packages.json')) as $row) {
            // Never overwrite a package that staff may have edited.
            if (! Package::withTrashed()->where('slug', $row['slug'])->exists()) {
                $this->import($row, $media);
            }
        }
    }

    /**
     * Create the package in this row, or replace the content of the one with the same address
     * (only for a deliberate content update; whether it is published and where it is listed stay as they are).
     */
    public function import(array $row, MediaLibrary $media): Package
    {
        $this->media = $media;
        $types = TourType::pluck('id', 'slug');
        $destinations = Destination::pluck('id', 'slug');
        $card = $row['card'] ?? [];
        $typeSlug = $row['tour_type'] ? (self::TYPE_SLUGS[$row['tour_type']] ?? $row['tour_type']) : null;

        $package = Package::withTrashed()->firstOrNew(['slug' => $row['slug']]);
        $kept = $package->exists ? $package->only(['is_published', 'is_featured', 'sort_order', 'home_order', 'urgency_style', 'urgency_label', 'offer_ends_at']) : [];
        $package->fill([
            'slug' => $row['slug'],
            'title' => $row['title'],
            'tour_type_id' => $typeSlug ? $types[$typeSlug] : null,
            'destination_id' => $destinations[$row['destination'] ?? $this->destination($row['mentions'])],
            'days' => $row['days'] ?: null,
            'nights' => $row['nights_listed'] ?: null,
            'regular_price' => $row['regular_price'],
            'price' => $row['price'],
            'summary' => Str::limit($row['description'], 160),
            'description' => $row['description'],
            'highlights' => $row['highlights'],
            'overnights' => $row['overnights'],
            // The old discount badge showed dollar savings as a percentage; it is now computed.
            'perks' => array_values(array_filter($card['perks'] ?? [], fn ($p) => ! preg_match('/%\s*Off/i', $p))),
            'booked_count' => $card['booked'] ?? null,
            'review_count' => $card['reviews'] ?? null,
            'review_noun' => $card['review_noun'] ?? 'Customer Reviews',
            ...$this->urgency($card['urgency'] ?? null),
            'card_media_id' => $this->image($row['card_image'], $row['title']),
            'hero_media_id' => $this->image($row['hero_image'], $row['title'], 1920, 800),
            'map_media_id' => $this->image($row['map_image'], $row['title'].' route map', 724, 1024),
            // A row marked "draft" waits in the admin, unpublished, until its text and images are complete.
            'is_published' => ! ($row['draft'] ?? false),
            'is_featured' => $row['home_position'] !== null,
            'sort_order' => $row['listing_position'] ?? 100,
            'home_order' => $row['home_position'] ?? 0,
        ]);
        $package->fill($kept)->save();
        $package->itineraryDays()->get()->each->delete();

        foreach ($row['itinerary'] as $order => $day) {
            $package->itineraryDays()->create([
                'title' => $day['title'],
                'body' => $day['body'],
                'media_ids' => array_values(array_filter(array_map(
                    fn ($source) => $this->image($source, $day['title'], 1024, 576),
                    $day['images'],
                ))),
                'sort_order' => $order + 1,
            ]);
        }

        return $package;
    }

    private function image(?string $source, string $fallbackAlt, int $width = 1200, int $height = 800): ?int
    {
        if (! $source) {
            return null;
        }

        if ($described = self::ALT[$this->media->key($source)] ?? null) {
            return $this->media->fromSource($source, $described, $width, $height)->id;
        }

        // File names such as "eilean-donan-castle-2" describe the place; generic names do not.
        $name = preg_replace('/(-\d+)+$/', '', basename($this->media->key($source)));
        $name = preg_replace('/^day-\d+-|-[0-9a-f]{13}$/', '', $name);
        $alt = preg_match('/untitled|frame|group|design|gemini|screenshot/', $name) ? $fallbackAlt : Str::headline($name);

        return $this->media->fromSource($source, $alt, $width, $height)->id;
    }

    private function destination(array $mentions): string
    {
        return match (true) {
            $mentions['england'] > 0 && $mentions['ireland'] > 0 => 'britain-and-ireland',
            $mentions['england'] > 0 => 'britain',
            $mentions['ireland'] > 0 => 'scotland-and-ireland',
            default => 'scotland',
        };
    }

    /** Turn "Prices go up in 3 days" style wording into a dated offer that expires by itself. */
    private function urgency(?string $text): array
    {
        if (! $text) {
            return ['urgency_style' => null, 'urgency_label' => null, 'offer_ends_at' => null];
        }

        if (strcasecmp($text, 'Today only') === 0) {
            return ['urgency_style' => 'time_left', 'urgency_label' => 'Today only', 'offer_ends_at' => now()->endOfDay()];
        }

        preg_match('/(\d+)\s*(hour|day)/i', $text, $m);

        return [
            'urgency_style' => str_starts_with($text, 'Prices') ? 'price_rise' : 'time_left',
            'urgency_label' => null,
            'offer_ends_at' => strtolower($m[2]) === 'hour' ? now()->addHours((int) $m[1]) : now()->addDays((int) $m[1]),
        ];
    }
}
