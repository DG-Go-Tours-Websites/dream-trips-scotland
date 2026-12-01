<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Services\MediaLibrary;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(MediaLibrary $media): void
    {
        $settings = [
            'brand_name' => 'Dream Trips Scotland',
            'legal_name' => 'Dream Trips Scotland',
            'phone' => '+1 866-217-6809',
            'email' => 'info@dreamtripsscotland.com',
            'address' => 'Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW',
            'notification_emails' => 'info@dreamtripsscotland.com',
            'gtm_id' => null, // added at launch, see docs/reference/CONTENT_TO_CONFIRM.md
            'footer_text' => '© Dream Trips Scotland. All rights reserved.',
            'default_seo_title' => 'Tours in Scotland | Self-drive | Chauffeur driven | Coach tours',
            'default_meta_description' => 'Plan your Scotland vacation with self-drive, chauffeur driven and coach tours from Dream Trips Scotland. Request a free quote.',
            'logo_media_id' => (string) $media->fromSource('2026/05/logo-scotland', 'Dream Trips Scotland', 198, 85)->id,
            'footer_logo_media_id' => (string) $media->fromSource('2023/11/logo-3', 'Dream Trips Scotland', 198, 85)->id,
            'default_social_media_id' => (string) $media->fromSource('2026/05/small-group-3', 'Scottish coastline with castle ruins', 1920, 1080)->id,
        ];

        // firstOrCreate: never overwrite a value that staff have changed.
        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
