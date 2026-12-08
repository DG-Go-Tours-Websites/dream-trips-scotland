<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The admin History tab: who created, changed, copied or deleted what, and when. Rows are never edited. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            // The name and email are kept as they were, so entries still read correctly after a user is removed.
            $table->foreignId('admin_user_id')->nullable()->constrained('admin_users')->nullOnDelete();
            $table->string('user_name');
            $table->string('user_email')->nullable();
            $table->string('action', 20)->index();
            $table->string('subject_type', 100)->index();
            $table->string('subject_id', 100)->nullable();
            $table->string('subject_label');
            $table->json('changes')->nullable();
            $table->string('route', 150)->nullable();
            $table->timestamp('created_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
