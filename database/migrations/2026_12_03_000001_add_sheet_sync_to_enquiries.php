<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Whether each enquiry has reached the Google Sheet. "off" means it arrived while the sheet was not connected. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->string('sheet_status', 20)->default('off')->index()->after('ghl_synced_at'); // off | pending | synced | failed
            $table->string('sheet_error', 500)->nullable()->after('sheet_status');
            $table->timestamp('sheet_synced_at')->nullable()->after('sheet_error');
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn(['sheet_status', 'sheet_error', 'sheet_synced_at']);
        });
    }
};
