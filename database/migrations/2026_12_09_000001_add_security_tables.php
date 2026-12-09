<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Admin sign-in security: two-factor columns, passkeys, a log of sign-in attempts and blocked IP addresses. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_users', function (Blueprint $table) {
            $table->text('two_factor_secret')->nullable()->after('password');            // encrypted
            $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret'); // hashed, JSON
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_recovery_codes');
            $table->unsignedBigInteger('two_factor_last_step')->nullable()->after('two_factor_confirmed_at'); // a code works once
        });

        Schema::create('admin_passkeys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_user_id')->constrained('admin_users')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('credential_id', 400)->unique();   // base64url
            $table->longText('credential_source');            // the library's record, as JSON
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });

        Schema::create('login_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->index();
            $table->string('email')->nullable();
            $table->string('method', 20);                      // password, two_factor, passkey
            $table->boolean('successful')->default(false);
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->index();
        });

        Schema::create('blocked_ips', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->unique();
            $table->string('source', 20);                      // local, network, manual
            $table->string('reason')->nullable();
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamp('blocked_until')->nullable();    // null = until someone unblocks it
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_ips');
        Schema::dropIfExists('login_attempts');
        Schema::dropIfExists('admin_passkeys');
        Schema::table('admin_users', function (Blueprint $table) {
            $table->dropColumn(['two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at', 'two_factor_last_step']);
        });
    }
};
