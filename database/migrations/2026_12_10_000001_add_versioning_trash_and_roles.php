<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** History snapshots (so changes can be restored), the Trash (soft deletes) and admin roles. Not enquiries. */
return new class extends Migration
{
    private const TRASHABLE = ['packages', 'articles', 'testimonials', 'team_members', 'partners', 'faqs', 'tour_types', 'destinations', 'quiz_steps', 'quiz_options', 'media'];

    public function up(): void
    {
        foreach (self::TRASHABLE as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->softDeletes()->index());
        }

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('subject_model')->nullable();
            $table->longText('before_state')->nullable();
            $table->longText('after_state')->nullable();
            $table->string('user_role', 20)->nullable();
        });

        // Everyone who already has an account keeps full access.
        Schema::table('admin_users', fn (Blueprint $table) => $table->string('role', 20)->default('admin'));
    }

    public function down(): void
    {
        foreach (self::TRASHABLE as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropIndex(['deleted_at']);
                $table->dropSoftDeletes();
            });
        }

        Schema::table('activity_logs', fn (Blueprint $table) => $table->dropColumn(['subject_model', 'before_state', 'after_state', 'user_role']));
        Schema::table('admin_users', fn (Blueprint $table) => $table->dropColumn('role'));
    }
};
