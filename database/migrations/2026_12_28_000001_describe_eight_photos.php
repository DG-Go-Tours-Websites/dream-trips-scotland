<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Screen-reader descriptions for photos that had none or only a file name.
 * A description staff have already written is left alone: only an empty one or the old
 * automatic one is replaced. Keep in step with PackageSeeder::ALT and the group page seeder.
 */
return new class extends Migration
{
    /** source => [new description, old automatic description] */
    private const PHOTOS = [
        '2025/05/small-group' => ['Piper in full Highland dress playing the bagpipes against a stone wall', ''],
        '2025/05/large-group' => ['Visitors in sun hats on a boat trip, looking up at a rocky cliff beside the water', ''],
        '2025/06/80730-edinburgh-castle-large-1-683fce21dbdcd' => ['Autumn view over Edinburgh’s rooftops to Edinburgh Castle', '80730 Edinburgh Castle Large 1 683Fce21Dbdcd'],
        '2026/12/day-13-edinburgh-2-6b192890ce3dc' => ['Dugald Stewart Monument on Calton Hill above the Edinburgh skyline', 'Edinburgh 2'],
        '2026/12/day-7-dublin-2-69dc9b4201a95' => ['River Liffey and Ha’penny Bridge in Dublin at sunset', 'Dublin 2'],
        '2026/12/day-7-stirling-2-6b19546d6e84e' => ['Aerial view of the Wallace Monument near Stirling', 'Stirling 2'],
        '2026/12/day-2-epic-6b19288b4a33f' => ['The EPIC sign outside the museum entrance in Dublin', 'Epic'],
        '2026/12/day-3-kilarney-national-park-6b19288bb6c82' => ['Still lake framed by autumn ferns in Killarney National Park', 'Kilarney National Park'],
    ];

    public function up(): void
    {
        foreach (self::PHOTOS as $source => [$alt, $old]) {
            DB::table('media')->where('source', $source)
                ->where(fn ($q) => $q->where('alt', $old)->orWhereNull('alt')->orWhere('alt', ''))
                ->update(['alt' => $alt]);
        }
    }

    public function down(): void
    {
        // The descriptions stay; there is nothing worth putting back.
    }
};
