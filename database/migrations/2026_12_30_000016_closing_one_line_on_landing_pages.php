<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Small Group, Escorted and Group Tours on a phone: the three reassurances in the closing section stay on
 * one line ("one_line_on_phone"). A section that already has the setting (staff changed it) is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['small-group-tours', 'escorted-tours', 'group-tours'] as $slug) {
            $page = DB::table('pages')->where('slug', $slug)->first();
            $row = $page ? DB::table('page_sections')->where('page_id', $page->id)->where('key', 'closing')->first() : null;
            if (! $row) {
                continue;
            }

            $data = json_decode($row->data, true) ?: [];
            if (array_key_exists('one_line_on_phone', $data)) {
                continue;
            }

            $data['one_line_on_phone'] = true;
            DB::table('page_sections')->where('id', $row->id)->update(['data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // Staff can switch the setting in the admin; nothing to undo.
    }
};
