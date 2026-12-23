<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('websites')) {
            return;
        }

        Schema::table('websites', function (Blueprint $table) {
            if (! Schema::hasColumn('websites', 'custom_domain')) {
                // The customer's own domain, connected as a Virtualmin alias of
                // the free *.sites.microweber.page site. Null until connected.
                $table->string('custom_domain')->nullable()->after('free_domain_name');
            }
            if (! Schema::hasColumn('websites', 'custom_domain_status')) {
                // pending (alias queued / awaiting DNS) | active (serving) | null
                $table->string('custom_domain_status')->nullable()->after('custom_domain');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('websites')) {
            return;
        }

        Schema::table('websites', function (Blueprint $table) {
            foreach (['custom_domain', 'custom_domain_status'] as $col) {
                if (Schema::hasColumn('websites', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
