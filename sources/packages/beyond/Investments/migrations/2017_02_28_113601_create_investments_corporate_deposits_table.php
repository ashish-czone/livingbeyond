<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsCorporateDepositsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_corporate_deposits', function (Blueprint $table) {
            $table->increments('corporate_deposit_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->string('corporate_name', 50)->nullable();
            $table->string('holder_name', 50)->nullable();
            $table->date('booking_date')->nullable();
            $table->date('maturity_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_corporate_deposits');
    }
}
