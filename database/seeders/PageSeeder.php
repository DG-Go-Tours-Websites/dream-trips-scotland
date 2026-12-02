<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Services\MediaLibrary;
use Closure;
use Illuminate\Database\Seeder;

/**
 * Every page except the home page (HomeSeeder). Each file in database/seeders/pages returns
 * fn (Closure $image): array of [slug => page]. See App\Services\PageSections for how sections work.
 * Existing pages and sections are left alone.
 */
class PageSeeder extends Seeder
{
    public function run(MediaLibrary $media): void
    {
        $image = fn (string $source, string $alt = '', int $width = 1200, int $height = 800): int => $media->fromSource($source, $alt, $width, $height)->id;

        foreach (glob(__DIR__.'/pages/*.php') as $file) {
            /** @var Closure $definition */
            $definition = require $file;

            foreach ($definition($image) as $slug => $data) {
                $this->page($slug, $data);
            }
        }
    }

    private function page(string $slug, array $data): void
    {
        $sections = $data['sections'] ?? [];
        unset($data['sections']);

        $page = Page::firstOrCreate(['slug' => $slug], $data);

        $order = 0;
        foreach ($sections as $key => $content) {
            // "hidden" in a definition creates the section switched off (it can be switched on in the admin).
            $active = ! ($content['hidden'] ?? false);
            unset($content['hidden']);
            $page->sections()->firstOrCreate(['key' => $key], ['data' => $content, 'sort_order' => ++$order, 'is_active' => $active]);
        }
    }
}
