<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class EpilogueTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('epilogues', function (Blueprint $table) {
            $table->increments('epilogue_id');
            $table->integer('user_id')->unique();
            $table->string('code')->nullable()->comment('code to send downloadable links');
            $table->string('path')->nullable();
            $table->string('filename')->nullable();
            $table->string('extension')->nullable();
            $table->tinyInteger('processed')->comment('0- uncompleted, 1- completed');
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
        Schema::dropIfExists('epilogues');
    }
}
