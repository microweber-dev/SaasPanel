<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('websites') && ! Schema::hasColumn('websites', 'order_id')) {
            Schema::table('websites', function (Blueprint $table) {
                $table->unsignedBigInteger('order_id')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        // non-destructive
    }
};
