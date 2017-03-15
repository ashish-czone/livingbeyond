<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsEquitySharesListedTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_equity_shares_listed', function (Blueprint $table) {
            $table->increments('share_listed_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->integer('demat_account_number')->comment('foregin key of financial accounts table');
            $table->string('demat_account_number_other', 50)->nullable();
            $table->string('share_name', 50)->nullable();
            $table->integer('number_of_shares_held')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_equity_shares_listed');
    }
}
