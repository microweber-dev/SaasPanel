<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SaaS websites table — one row per provisioned Microweber site on the
 * Virtualmin host. Idempotent: creates the table if missing, otherwise adds
 * only the columns this module needs (the legacy v3 `websites` table may
 * already exist from an older install).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('websites')) {
            Schema::create('websites', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('name')->nullable();
                $table->string('domain')->nullable()->index();
                $table->string('domain_type')->nullable();          // free_domain | custom
                $table->string('free_domain_name')->nullable();     // the chosen subdomain label
                $table->string('status')->default('pending')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('subscription_plan_id')->nullable()->index();
                $table->string('template_name')->nullable();
                $table->string('db_driver')->nullable();
                $table->string('install_type')->nullable();
                $table->string('system_username')->nullable();
                $table->unsignedBigInteger('remote_installation_id')->nullable();
                $table->string('admin_email')->nullable();
                $table->string('admin_username')->nullable();
                $table->text('error_message')->nullable();
                $table->integer('is_hidden')->default(0);
                $table->timestamps();
            });

            return;
        }

        // Table exists (legacy) — add any missing columns.
        Schema::table('websites', function (Blueprint $table) {
            foreach ([
                'template_name' => fn () => $table->string('template_name')->nullable(),
                'db_driver' => fn () => $table->string('db_driver')->nullable(),
                'install_type' => fn () => $table->string('install_type')->nullable(),
                'system_username' => fn () => $table->string('system_username')->nullable(),
                'remote_installation_id' => fn () => $table->unsignedBigInteger('remote_installation_id')->nullable(),
                'admin_email' => fn () => $table->string('admin_email')->nullable(),
                'admin_username' => fn () => $table->string('admin_username')->nullable(),
                'error_message' => fn () => $table->text('error_message')->nullable(),
                'subscription_plan_id' => fn () => $table->unsignedBigInteger('subscription_plan_id')->nullable(),
            ] as $col => $add) {
                if (! Schema::hasColumn('websites', $col)) {
                    $add();
                }
            }
        });
    }

    public function down(): void
    {
        // Non-destructive: leave the table in place (shared with legacy schema).
    }
};
