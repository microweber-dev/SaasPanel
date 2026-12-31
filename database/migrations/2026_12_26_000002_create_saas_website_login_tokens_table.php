<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Short-lived one-time tokens for manager-mediated SSO into a tenant site.
 * The manager mints a token (recording the owner's identity + target domain),
 * redirects the owner's browser to the tenant's /login-with-token, and the
 * tenant calls back /api/websites/verify-login-token to validate + consume it.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('saas_website_login_tokens')) {
            Schema::create('saas_website_login_tokens', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('token')->index();
                $table->string('domain')->index();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('email')->nullable();
                $table->string('first_name')->nullable();
                $table->string('last_name')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('saas_website_login_tokens');
    }
};
