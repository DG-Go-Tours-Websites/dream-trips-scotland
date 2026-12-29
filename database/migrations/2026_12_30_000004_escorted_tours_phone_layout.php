<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Escorted Tours on a phone: the trust strip and the "Driven By Experts" section are hidden
 * ("hide_on_mobile"). The three carousels are view-only, so they need no data.
 * A section that already has the setting (staff changed it) is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('slug', 'escorted-tours')->first();
        if (! $page) {
            return;
        }

        foreach (['trust', 'about'] as $key) {
            $row = DB::table('page_sections')->where('page_id', $page->id)->where('key', $key)->first();
            if (! $row) {
                continue;
            }

            $data = json_decode($row->data, true) ?: [];
            if (array_key_exists('hide_on_mobile', $data)) {
                continue;
            }

            $data['hide_on_mobile'] = true;
            DB::table('page_sections')->where('id', $row->id)->update(['data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // Staff can switch the setting in the admin; nothing to undo.
    }
};
