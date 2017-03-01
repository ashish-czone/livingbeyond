<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsModesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_modes', function (Blueprint $table) {
            $table->increments('mode_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->integer('financial_account_id')->comment('foregin key of financial accounts table')->nullable();
            $table->integer('consultant_id')->comment('foregin key of consultants table')->nullable();
            $table->string('other', 50)->nullable();
            $table->string('type', 10)->comment('online/physical');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_modes');
    }
}
