<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsEquitySharesUnlistedTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_equity_shares_unlisted', function (Blueprint $table) {
            $table->increments('share_unlisted_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->string('company_name', 50);
            $table->string('corporate_identification_number', 50)->comment('(CIN)');
            $table->integer('number_of_shares_held');
            $table->string('share_certificate_number', 50);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_equity_shares_unlisted');
    }
}
