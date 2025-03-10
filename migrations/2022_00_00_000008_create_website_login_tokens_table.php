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
        if (!Schema::hasTable('website_login_tokens')) {
            Schema::create('website_login_tokens', function (Blueprint $table) {
                $table->bigIncrements('id');

                $table->integer('website_id')->nullable();
                $table->integer('user_id')->nullable();
                $table->string('domain')->nullable();
                $table->text('token')->nullable();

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
        Schema::drop('website_login_tokens');
    }
};
