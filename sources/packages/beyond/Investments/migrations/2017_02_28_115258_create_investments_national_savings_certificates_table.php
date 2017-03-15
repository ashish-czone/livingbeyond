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
            $table->string('holder_name', 50)->nullable();
            $table->string('certificate_number', 50)->nullable();
            $table->float('amount')->nullable();
            $table->date('date_of_maturity')->nullable();
            $table->string('issuing_institution', 50)->nullable();
            $table->string('issuing_institution_address', 80)->nullable();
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
