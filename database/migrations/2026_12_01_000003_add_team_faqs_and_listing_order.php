<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Packages have one order in listings (sort_order) and another on the home page.
        Schema::table('packages', function (Blueprint $table) {
            $table->unsignedInteger('home_order')->default(0)->after('sort_order');
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('page', 40)->index(); // slug of the page that lists them
            $table->string('team')->nullable();  // sub-heading, e.g. "Booking Team"
            $table->string('name');
            $table->text('bio')->nullable();
            $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('team_members');
        Schema::table('packages', fn (Blueprint $table) => $table->dropColumn('home_order'));
    }
};
