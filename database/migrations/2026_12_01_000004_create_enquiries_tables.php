<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Every enquiry, with the consent evidence and marketing attribution captured at the time. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('form_name', 120);
            $table->string('status', 20)->default('new')->index();
            $table->string('source', 150)->default('direct')->index();

            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('email', 190)->index();
            $table->string('phone', 20);                    // E.164
            $table->string('phone_country', 2);

            $table->date('travel_date')->nullable();
            $table->string('time_of_year', 20)->nullable();
            $table->string('group_size', 10)->nullable();
            $table->string('nights', 10)->nullable();
            $table->string('second_quote', 10)->nullable();
            $table->text('special_request')->nullable();
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('package_name')->nullable();     // kept if the package is later removed
            $table->json('quiz_answers')->nullable();

            // Consent evidence: what was agreed, the exact words, and where it came from.
            $table->boolean('consent');
            $table->text('consent_text');
            $table->string('consent_version', 30);
            $table->timestamp('consented_at');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->string('page_url', 500)->nullable();

            $table->json('first_touch')->nullable();
            $table->json('last_touch')->nullable();

            $table->string('ghl_status', 20)->default('off')->index(); // off | pending | synced | failed
            $table->string('ghl_contact_id', 80)->nullable();
            $table->string('ghl_error', 500)->nullable();
            $table->timestamp('ghl_synced_at')->nullable();

            $table->timestamps();
            $table->index('created_at');
        });

        Schema::create('enquiry_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enquiry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiry_notes');
        Schema::dropIfExists('enquiries');
    }
};
