<?php

use App\Models\Package;
use App\Services\MediaLibrary;
use Database\Seeders\PackageSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;

/**
 * Adds four packages copied from the old site (December 2026) to a database that already has content.
 * They are created UNPUBLISHED ("draft" in packages.json): they show in Admin > Packages only, not on the website,
 * until someone ticks "Published" in the admin. A package that already exists, even in the Trash, is left alone.
 * Seeders never add to an existing site, so this creates only these four, with their images from database/seeders/media.
 */
return new class extends Migration
{
    private const SLUGS = [
        'highlands-isles-ancient-wonders-2',
        'a-journey-through-britain-castles-coastlines-culture',
        'scenic-britain-castles-countryside-culture',
        'grand-journey-through-britain-ireland',
    ];

    public function up(): void
    {
        // A new, empty database (a fresh install or the tests) gets them from the seeders instead.
        if (! Package::withTrashed()->exists()) {
            return;
        }

        $media = app(MediaLibrary::class);
        $seeder = new PackageSeeder;

        foreach (File::json(database_path('seeders/data/packages.json')) as $row) {
            if (in_array($row['slug'], self::SLUGS, true) && ! Package::withTrashed()->where('slug', $row['slug'])->exists()) {
                $seeder->import($row, $media);
            }
        }
    }

    public function down(): void
    {
        // Staff can edit, publish or delete them in the admin; nothing to undo.
    }
};
