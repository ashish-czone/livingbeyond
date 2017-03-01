<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsLoansTakenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_loans_taken', function (Blueprint $table) {
            $table->increments('loan_taken_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->string('lender_name');
            $table->float('amount_due');
            $table->date('date_of_loan_start');
            $table->decimal('rate_of_interest',3,3);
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
        Schema::dropIfExists('investments_loans_taken');
    }
}
