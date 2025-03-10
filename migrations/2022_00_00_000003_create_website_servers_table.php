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

        if (!Schema::hasTable('website_servers')) {
            Schema::create('website_servers', function (Blueprint $table) {

                $table->bigIncrements('id');

                $table->string('external_id')->nullable();

                $table->string('name')->nullable();
                $table->string('type')->nullable();
                $table->longText('settings')->nullable();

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
        Schema::drop('website_servers');
    }
};
