<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\TourType;
use App\Services\MediaLibrary;
use Illuminate\Database\Seeder;

class TourSeeder extends Seeder
{
    public function run(MediaLibrary $media): void
    {
        $types = [
            [
                'slug' => 'self-drive',
                'name' => 'Self Drive',
                'packages_heading' => 'Self-Drive Packages',
                'packages_intro' => 'These are our most loved itineraries, perfected over years of delighting travellers.',
                'tagline' => 'Your Scotland. Your Pace. Total Freedom.',
                'best_for' => 'BEST FOR COUPLES · FAMILIES · INDEPENDENT TRAVELERS',
                'image' => ['2026/06/gemini_generated_image_knz9urknz9urknz9', 'Driver at the wheel on a Highland road'],
            ],
            [
                'slug' => 'private-escorted',
                'name' => 'Chauffeur Driven',
                'packages_heading' => 'Chauffeur Driven Packages',
                'packages_intro' => 'Sit back and relax as our expert drivers guide you through our most celebrated luxury itineraries.',
                'tagline' => 'Scotland’s Beauty, Experienced in Comfort',
                'best_for' => 'BEST FOR · COUPLES · SOLO TRAVELLERS · LUXURY SEEKERS',
                'image' => ['2026/06/untitled-design-45-6a311c9c4853e', 'Chauffeur driven car on a road below Scottish mountains'],
            ],
            [
                'slug' => 'coach-tours',
                'name' => 'Coach Tours',
                'packages_heading' => 'Coach Tours Packages',
                'packages_intro' => 'Share the adventure with fellow explorers on our most popular guided group itineraries.',
                'tagline' => 'Effortless Travel. Iconic Routes. Shared Discovery.',
                'best_for' => 'BEST FOR · SOLO TRAVELLERS · COUPLES · SOCIAL EXPLORERS',
                'image' => ['2026/05/cooach', 'Tour coach parked beside Eilean Donan Castle'],
            ],
        ];

        foreach ($types as $order => $type) {
            [$source, $alt] = $type['image'];
            unset($type['image']);
            TourType::withTrashed()->firstOrCreate(['slug' => $type['slug']], $type + [
                'sort_order' => $order + 1,
                'media_id' => $media->fromSource($source, $alt, 800, 1000)->id,
            ]);
        }

        foreach (['Scotland', 'Scotland and Ireland', 'Britain', 'Britain and Ireland'] as $order => $name) {
            Destination::withTrashed()->firstOrCreate(['slug' => str($name)->slug()->value()], ['name' => $name, 'sort_order' => $order + 1]);
        }
    }
}
