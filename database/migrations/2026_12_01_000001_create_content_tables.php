<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Everything a non-developer edits: settings, images, packages and page content. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('source')->nullable()->unique(); // where the file came from, e.g. 2025/05/dunkeld
            $table->string('directory')->nullable();        // folder on the "public" disk
            $table->unsignedInteger('width');
            $table->unsignedInteger('height');
            $table->json('variants')->nullable();           // generated WebP widths
            $table->string('alt')->default('');
            $table->boolean('is_placeholder')->default(false);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('tour_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();     // also the public URL, e.g. /self-drive
            $table->string('packages_heading');
            $table->text('packages_intro')->nullable();
            $table->string('tagline')->nullable();
            $table->string('best_for')->nullable();
            $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('tour_type_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('days')->nullable();
            $table->unsignedSmallInteger('nights')->nullable();
            $table->unsignedInteger('regular_price')->nullable(); // struck-through "From" price
            $table->unsignedInteger('price')->nullable();         // price shown large
            $table->char('currency', 3)->default('USD');
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->json('highlights')->nullable();
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->json('overnights')->nullable();
            $table->json('perks')->nullable();                     // tick list on cards
            $table->unsignedInteger('booked_count')->nullable();
            $table->unsignedInteger('review_count')->nullable();
            $table->string('review_noun')->default('Customer Reviews');
            $table->string('urgency_style', 20)->nullable();       // price_rise | time_left
            $table->string('urgency_label')->nullable();           // overrides the generated wording
            $table->timestamp('offer_ends_at')->nullable();        // the notice hides after this
            $table->foreignId('card_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('hero_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('map_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);        // shown on the home page
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->foreignId('social_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->boolean('noindex')->default(false);
            $table->timestamps();
        });

        Schema::create('package_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
        });

        Schema::create('package_itinerary_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body')->nullable();
            $table->json('media_ids')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
        });

        Schema::create('package_faqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('sort_order')->default(0);
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->longText('body')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->foreignId('social_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->boolean('noindex')->default(false);
            $table->timestamps();
        });

        // Editable blocks of a designed page; "data" holds that block's wording and image ids.
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->string('key');
            $table->json('data');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['page_id', 'key']);
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('context', 20)->default('home')->index(); // home | contact | package
            $table->string('name');
            $table->string('trip')->nullable();
            $table->string('title')->nullable();
            $table->string('date_label')->nullable();
            $table->text('quote');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();
            $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->date('published_on')->nullable();
            $table->boolean('is_published')->default(true);
            $table->string('seo_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->boolean('noindex')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['articles', 'partners', 'testimonials', 'page_sections', 'pages', 'package_faqs',
            'package_itinerary_days', 'package_images', 'packages', 'destinations', 'tour_types',
            'settings', 'media'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
