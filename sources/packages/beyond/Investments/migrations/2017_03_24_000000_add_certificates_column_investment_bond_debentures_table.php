<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCertificatesColumnInvestmentBondDebenturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('investments_bond_debentures', function (Blueprint $table) {
            $table->string('certificate_number', 50)->after('bond_debenture_name')->nullable();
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
        Schema::table('investments_bond_debentures', function (Blueprint $table) {
            $table->dropColumn('certificate_number');
            $table->dropColumn('amount');
        });
    }
}
