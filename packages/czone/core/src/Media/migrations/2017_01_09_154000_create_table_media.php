<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

class CreateTableMedia extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('media', function ($table) {
            $table->increments('id');
            $table->integer('uploadable_id');
            $table->string('uploadable_type');
            $table->string('collection')->nullable();
            $table->integer('created_by');
            $table->text('file_path');
            $table->text('meta_data');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('media');
    }
}
