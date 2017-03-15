<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsRecurringDepositsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_recurring_deposits', function (Blueprint $table) {
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->integer('bank_name')->comment('foregin key of financial accounts table')->nullable();
            $table->string('other_bank', 50)->nullable();
            $table->string('deposit_number',35)->nullable();
            $table->string('holder_name', 50)->nullable();
            $table->date('booking_date')->nullable();
            $table->date('maturity_date')->nullable();
            $table->float('amount')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_recurring_deposits');
    }
}
