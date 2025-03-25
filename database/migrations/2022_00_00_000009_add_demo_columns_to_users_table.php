<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dateTime('demo_started_at')->nullable();
            $table->integer('demo_expired')->default(0)->nullable();
            $table->dateTime('demo_expired_at')->default(0)->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('demo_started_at');
            $table->dropColumn('demo_expired');
            $table->dropColumn('demo_expired_at');
        });
    }
};
