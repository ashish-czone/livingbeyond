<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsNationalPensionSchemeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_national_pension_scheme', function (Blueprint $table) {
            $table->increments('pension_scheme_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->string('holder_name', 50)->nullable();
            $table->string('permanent_retirement_account_number', 50)->comment('PRAN')->nullable();
            $table->string('pension_fund_manager', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_national_pension_scheme');
    }
}
