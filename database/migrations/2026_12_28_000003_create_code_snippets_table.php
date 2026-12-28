<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Header & Footer tab: scripts, styles and HTML added to the public pages by an Admin. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('code_snippets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('type', 10)->default('script'); // script | style | html
            $table->string('placement', 20)->default('head'); // head | body_start | body_end
            $table->longText('code');
            $table->string('scope', 10)->default('all'); // all | pages
            $table->json('pages')->nullable(); // addresses such as "/", "/self-drive", "/package/some-tour"
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('code_snippets');
    }
};
