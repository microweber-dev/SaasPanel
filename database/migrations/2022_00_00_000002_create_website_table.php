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

        if (!Schema::hasTable('websites')) {
            Schema::create('websites', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('name')->nullable();
                $table->string('screenshot')->nullable();
                $table->string('domain')->nullable();
                $table->string('domain_type')->nullable();
                $table->string('free_domain')->nullable();
                $table->string('free_domain_name')->nullable();
                $table->string('status')->nullable();
                $table->string('security_transfer_code')->nullable();
                $table->integer('user_id')->nullable();
                $table->integer('website_template_id')->nullable();
                $table->integer('website_server_id')->nullable();
                $table->integer('is_template_installed')->nullable();
                $table->integer('is_hidden')->default(0)->nullable();
                $table->integer('show_external_ads')->nullable();
                $table->integer('is_published')->nullable();
                $table->integer('is_spam')->nullable();
                $table->integer('is_for_termination')->nullable();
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
        Schema::drop('websites');
    }
};
