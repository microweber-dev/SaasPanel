<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Marks a saas_websites row as an unclaimed "prepared" pool site. A prepared
 * site is fully provisioned up-front and owned by the prepared-accounts owner
 * user; claiming it (reassigning user_id, unhiding) is near-instant.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('websites') && ! Schema::hasColumn('websites', 'is_prepared')) {
            Schema::table('websites', function (Blueprint $table) {
                $table->boolean('is_prepared')->default(false)->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('websites') && Schema::hasColumn('websites', 'is_prepared')) {
            Schema::table('websites', function (Blueprint $table) {
                $table->dropColumn('is_prepared');
            });
        }
    }
};
