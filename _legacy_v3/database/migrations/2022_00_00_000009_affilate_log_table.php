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

        app()->database_manager->build_tables($this->getSchema());

    }

    public function getSchema()
    {
        return [
            'affiliates_log'=>[

                'affiliate_id' => 'integer',
                'user_id' => 'integer',
                'created_at' => 'dateTime',
                'updated_at' => 'dateTime',

            ]
        ];
    }

};
