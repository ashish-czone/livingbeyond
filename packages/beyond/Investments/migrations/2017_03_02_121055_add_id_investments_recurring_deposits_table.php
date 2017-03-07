<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdInvestmentsRecurringDepositsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('investments_recurring_deposits', function (Blueprint $table) {
            $table->increments('recurring_deposit_id')->first();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('investments_recurring_deposits', function (Blueprint $table) {
            $table->dropColumn('recurring_deposit_id');
        });
    }
}
