<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsMutualFundsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_mutual_funds', function (Blueprint $table) {
            $table->increments('mutual_fund_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->string('fund_house_name', 50);
            $table->string('scheme_name', 50);
            $table->integer('units_held');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_mutual_funds');
    }
}
