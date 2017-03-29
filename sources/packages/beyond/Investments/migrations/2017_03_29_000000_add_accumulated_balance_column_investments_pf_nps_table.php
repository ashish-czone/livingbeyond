<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAccumulatedBalanceColumnInvestmentsPfNpsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('investments_provident_funds', function (Blueprint $table) {
            $table->string('accumulated_balance', 25)->after('universal_account_number')->nullable();

        });
        Schema::table('investments_national_pension_scheme', function (Blueprint $table) {
            $table->string('accumulated_balance', 25)->after('pension_fund_manager')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('investments_provident_funds', function (Blueprint $table) {

            $table->dropColumn('accumulated_balance');
        });
        Schema::table('investments_national_pension_scheme', function (Blueprint $table) {

            $table->dropColumn('accumulated_balance');
        });
    }
}
