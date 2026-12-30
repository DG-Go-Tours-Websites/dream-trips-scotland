<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The Group Tours and Luxury Tours search descriptions were over 160 characters, which search results cut.
 * Shortened only where the page still has the original text (staff edits are left alone).
 */
return new class extends Migration
{
    private const CHANGES = [
        'group-tours' => [
            'Private group tours of Scotland for families, friends and teams: expert guides, handpicked stays and a driver. Crafted group tours with every detail handled. Request a free quote.',
            'Private group tours of Scotland for families, friends and teams: expert guides, handpicked stays and a driver. Request a free quote.',
        ],
        'luxury-tours' => [
            'Luxury private tours of Scotland: château stays, exclusive estate access and Michelin-starred dining, guided by those who know Scotland’s hidden treasures. Request a free quote.',
            'Luxury private tours of Scotland: château stays, exclusive estate access and Michelin-starred dining with expert local guides. Request a free quote.',
        ],
    ];

    public function up(): void
    {
        foreach (self::CHANGES as $slug => [$old, $new]) {
            DB::table('pages')->where('slug', $slug)->where('meta_description', $old)->update(['meta_description' => $new]);
        }
    }

    public function down(): void
    {
        // Staff can edit the description in the admin; nothing to undo.
    }
};
