<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsNationalSavingsCertificatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_national_savings_certificates', function (Blueprint $table) {
            $table->increments('certificate_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->string('holder_name', 50);
            $table->string('certificate_number', 50);
            $table->float('amount');
            $table->date('date_of_maturity');
            $table->string('issuing_institution', 50);
            $table->string('issuing_institution_address', 80);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_national_savings_certificates');
    }
}
