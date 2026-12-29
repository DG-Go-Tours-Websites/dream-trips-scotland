<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Private Tours on a phone: the three reassurances in the closing section stay on one line
 * ("one_line_on_phone"). A section that already has the setting (staff changed it) is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('slug', 'private-tours')->first();
        if (! $page) {
            return;
        }

        $row = DB::table('page_sections')->where('page_id', $page->id)->where('key', 'closing')->first();
        if (! $row) {
            return;
        }

        $data = json_decode($row->data, true) ?: [];
        if (array_key_exists('one_line_on_phone', $data)) {
            return;
        }

        $data['one_line_on_phone'] = true;
        DB::table('page_sections')->where('id', $row->id)->update(['data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    }

    public function down(): void
    {
        // Staff can switch the setting in the admin; nothing to undo.
    }
};
