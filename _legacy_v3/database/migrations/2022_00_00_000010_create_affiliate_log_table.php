<?php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('affiliates_log')) {
            Schema::create('affiliates_log', function (Blueprint $table) {

                $table->bigIncrements('id');

                $table->integer('user_id')->nullable();
                $table->integer('affiliate_id')->nullable();

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('affiliates_log');
    }
};
