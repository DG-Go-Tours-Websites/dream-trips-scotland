<?php

use App\Models\Page;
use App\Services\MediaLibrary;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds the Escorted Tours landing page (/escorted-tours) to a database that already has content.
 * Seeders never add to an existing site, and running them all would bring back anything staff deleted, so this
 * creates only this one page (and its sections), and only if the address is not taken yet.
 * Its images come from database/seeders/media; the packages it lists are the existing chauffeur driven ones.
 */
return new class extends Migration
{
    public function up(): void
    {
        // A new, empty database (a fresh install or the tests) gets the page from the seeders instead.
        if (! Page::query()->exists() || Page::where('slug', 'escorted-tours')->exists()) {
            return;
        }

        $media = app(MediaLibrary::class);
        $image = fn (string $source, string $alt = '', int $width = 1200, int $height = 800): int => $media->fromSource($source, $alt, $width, $height)->id;

        $data = (require database_path('seeders/pages/36-escorted-tours.php'))($image)['escorted-tours'];
        $sections = $data['sections'];
        unset($data['sections']);

        $page = Page::create(['slug' => 'escorted-tours'] + $data);

        $order = 0;
        foreach ($sections as $key => $content) {
            $page->sections()->create(['key' => $key, 'data' => $content, 'sort_order' => ++$order, 'is_active' => true]);
        }
    }

    public function down(): void
    {
        // The page can be switched off or deleted in the admin; nothing to undo.
    }
};
