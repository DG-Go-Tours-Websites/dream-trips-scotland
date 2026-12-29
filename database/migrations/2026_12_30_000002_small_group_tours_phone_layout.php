<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Small Group Tours on a phone: the stats strip and the "Expertly Guided Scotland" section are hidden
 * ("hide_on_mobile"). The three carousels are view-only, so they need no data.
 * A section that already has the setting (staff changed it) is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('slug', 'small-group-tours')->first();
        if (! $page) {
            return;
        }

        foreach (['stats', 'about'] as $key) {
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
