<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsProvidentFundsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_provident_funds', function (Blueprint $table) {
            $table->increments('provident_fund_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->string('pf_type', 5)->comment('EPF/PPF')->nullable();
            $table->string('holder_name', 50)->nullable();
            $table->string('pf_membership_number', 50)->nullable();
            $table->date('date_of_commencement_of_pf_membership')->nullable();
            $table->string('eps_membership_number', 50)->nullable();
            $table->string('universal_account_number', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_provident_funds');
    }
}
