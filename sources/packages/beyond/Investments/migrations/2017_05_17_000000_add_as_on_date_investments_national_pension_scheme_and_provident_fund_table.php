<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAsOnDateInvestmentsNationalPensionSchemeAndProvidentFundTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('investments_national_pension_scheme', function ($table) {
            $table->date('as_on_date')->nullable();
        });

        Schema::table('investments_provident_fund', function ($table) {
            $table->date('as_on_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('investments_national_pension_scheme', function ($table) {
            $table->dropColumn('as_on_date');
        });

        Schema::table('investments_provident_fund', function ($table) {
            $table->dropColumn('as_on_date');
        });
    }
}
