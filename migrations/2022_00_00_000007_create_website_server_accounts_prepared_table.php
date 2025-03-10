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
        if (!Schema::hasTable('website_server_accounts_prepared')) {
            Schema::create('website_server_accounts_prepared', function (Blueprint $table) {

                $table->bigIncrements('id');

                $table->integer('website_server_id')->nullable();
                $table->integer('website_id')->nullable();
                $table->integer('website_template_id')->nullable();
                $table->integer('user_id')->nullable();
                $table->string('domain')->nullable();
                $table->string('status')->nullable();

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
        Schema::drop('website_server_accounts_prepared');
    }
};
