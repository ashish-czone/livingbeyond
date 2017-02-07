<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClientsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name',35);
            $table->string('phone',10);
            $table->string('contact_person',35);
            $table->string('email');
            $table->string("website");
            $table->string('address');
            $table->string('office_address');
            $table->string('type',10);
            $table->string('reffrence',35);
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('clients');
    }

}
