<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The home page's Gallery and Latest Articles sections are hidden on phones ("hide_on_mobile").
 * The About page reuses the home articles section, so it says false to keep showing it.
 * A section that already has the setting (staff changed it) is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->set('home', 'gallery', true);
        $this->set('home', 'articles', true);
        $this->set('about-us', 'articles', false, onlyIfShared: true);
    }

    public function down(): void
    {
        // Staff can switch the setting in the admin; nothing to undo.
    }

    private function set(string $pageSlug, string $key, bool $value, bool $onlyIfShared = false): void
    {
        $page = DB::table('pages')->where('slug', $pageSlug)->first();
        $row = $page ? DB::table('page_sections')->where('page_id', $page->id)->where('key', $key)->first() : null;
        if (! $row) {
            return;
        }

        $data = json_decode($row->data, true) ?: [];
        if (array_key_exists('hide_on_mobile', $data) || ($onlyIfShared && empty($data['shared']))) {
            return;
        }

        $data['hide_on_mobile'] = $value;
        DB::table('page_sections')->where('id', $row->id)->update(['data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    }
};
