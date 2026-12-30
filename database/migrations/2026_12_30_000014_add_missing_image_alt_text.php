<?php

use Database\Seeders\MediaAltSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Describes the images that had no alt text (reviewer photos, section backgrounds, a few photos and route
 * maps) and replaces filename-style alt text such as "Screenshot". Alt text staff have written is kept.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('media')) {
            MediaAltSeeder::apply();
        }
    }

    public function down(): void
    {
        // Alt text can be edited in the admin Media tab; nothing to undo.
    }
};
