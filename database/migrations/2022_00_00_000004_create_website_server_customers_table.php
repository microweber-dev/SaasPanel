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

        if (!Schema::hasTable('website_server_customers')) {
            Schema::create('website_server_customers', function (Blueprint $table) {

                $table->bigIncrements('id');

                $table->string('external_id')->nullable();

                $table->string('name')->nullable();
                $table->string('username')->nullable();
                $table->string('email')->nullable();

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
        Schema::drop('website_server_customers');
    }
};
