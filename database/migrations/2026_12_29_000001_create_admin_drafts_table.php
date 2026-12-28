<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Unsaved form changes kept when the inactivity sign-out ends a session, so they can be restored after signing in. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_user_id')->constrained('admin_users')->cascadeOnDelete();
            $table->string('path', 500); // the page being edited, e.g. /admin/pages/5/edit
            $table->char('path_hash', 40); // sha1 of path, so one draft per person and page can be unique
            $table->longText('fields'); // the form's values as JSON, never passwords or keys
            $table->timestamps();
            $table->unique(['admin_user_id', 'path_hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_drafts');
    }
};
