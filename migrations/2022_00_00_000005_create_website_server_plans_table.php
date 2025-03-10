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

        if (!Schema::hasTable('website_server_plans')) {
            Schema::create('website_server_plans', function (Blueprint $table) {

                $table->bigIncrements('id');

                $table->string('name')->nullable();
                $table->longText('description')->nullable();
                $table->string('external_id')->nullable();
                $table->integer('website_server_id')->nullable();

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
        Schema::drop('website_server_plans');
    }
};
