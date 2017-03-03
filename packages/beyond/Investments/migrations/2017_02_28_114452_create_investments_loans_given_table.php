<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsLoansGivenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_loans_given', function (Blueprint $table) {
            $table->increments('loan_given_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->string('borrower_name', 50);
            $table->float('amount_due');
            $table->date('date_of_giving_loan');
            $table->decimal('rate_of_interest',4,2);
            $table->string('rate_pa_pm', 5)->comment('pa- per annum, pm- per month');
            $table->string('interest_calculation_method')->comment('simple, compound');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_loans_given');
    }
}
