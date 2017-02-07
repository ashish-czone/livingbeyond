<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableConfidants extends Migration
{
    /**
     * Run the migrations.
     *
     *  php artisan migrate --path=packages/beyond/user-details/src/migrations

     * @return void
     */
    public function up()
    {
        Schema::create('confidants', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('address');
            $table->string('phone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('confidants');
    }
}
