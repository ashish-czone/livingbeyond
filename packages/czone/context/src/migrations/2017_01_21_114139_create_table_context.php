<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

class CreateTableContext extends Migration
{
    /**
     * Running the migration without publishing
     * php artisan migrate --path=packages/czone/subscriptions/src/migrations
     *
     */
    public function up()
    {
        Schema::create('context', function ($table) {
            $table->increments('id');
            $table->integer('title');
            $table->integer('content');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('context');
    }
}
