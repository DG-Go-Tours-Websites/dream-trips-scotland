<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Loads the starting content recovered from the previous website.
 * Safe to re-run: existing records are left alone. "php artisan migrate:fresh --seed" resets
 * everything, which also restarts the offer countdowns and deletes any edits.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        ini_set('memory_limit', '512M');

        $this->call([
            SettingSeeder::class,
            TourSeeder::class,
            PackageSeeder::class,
            QuizSeeder::class,
            HomeSeeder::class,
            PageSeeder::class,
            ContentSeeder::class,
            MediaAltSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
