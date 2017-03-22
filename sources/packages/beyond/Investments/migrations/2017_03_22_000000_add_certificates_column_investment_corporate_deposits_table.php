<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCertificatesColumnInvestmentCorporateDepositsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('investments_corporate_deposits', function (Blueprint $table) {
            $table->string('certificate_number', 50)->after('corporate_name')->nullable();
            $table->string('amount', 25)->after('certificate_number')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('investments_corporate_deposits', function (Blueprint $table) {
            $table->dropColumn('certificate_number');
            $table->dropColumn('amount');
        });
    }
}
