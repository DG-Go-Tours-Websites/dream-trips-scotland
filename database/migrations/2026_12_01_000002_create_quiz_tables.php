<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The hero survey. Steps and options are data so they can be edited in the admin. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_steps', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();           // stable name stored with each answer
            $table->string('question');
            $table->string('type', 20)->default('tiles'); // tiles | select
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('quiz_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_step_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('value');
            $table->string('icon')->nullable();        // built-in icon name (see components/icon)
            $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete(); // overrides icon
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_options');
        Schema::dropIfExists('quiz_steps');
    }
};
