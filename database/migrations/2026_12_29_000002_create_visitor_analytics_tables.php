<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Visitor analytics: monthly totals, plus a month's anonymous visitor fingerprints (only needed until the month is over). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics_months', function (Blueprint $table) {
            $table->char('month', 7)->primary(); // 2026-12
            $table->unsignedBigInteger('visits')->default(0);
            $table->unsignedBigInteger('page_views')->default(0);
            $table->unsignedBigInteger('visitors')->default(0); // unique visitors that month
        });

        Schema::create('analytics_visitors', function (Blueprint $table) {
            $table->id();
            $table->char('month', 7);
            $table->char('visitor', 64); // HMAC of address and browser, different every month: cannot be traced back or followed across months
            $table->dateTime('last_seen');
            $table->unique(['month', 'visitor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_visitors');
        Schema::dropIfExists('analytics_months');
    }
};
