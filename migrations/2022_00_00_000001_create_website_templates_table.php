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

        if (!Schema::hasTable('website_templates')) {
            Schema::create('website_templates', function (Blueprint $table) {

                $table->bigIncrements('id');
                $table->string('name')->nullable();
                $table->string('target_dir')->nullable();

                $table->string('screenshot')->nullable();
                $table->string('screenshot_large')->nullable();

                $table->string('demo_url')->nullable();

                $table->longText('categories')->nullable();
                $table->longText('keywords')->nullable();

                $table->integer('whmcs_product_option_config_id')->nullable();
                $table->integer('whmcs_product_option_id')->nullable();
                $table->string('whmcs_product_option_name')->nullable();

                $table->integer('position');
                $table->integer('is_disabled')->nullable();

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
        Schema::drop('website_templates');
    }
};
