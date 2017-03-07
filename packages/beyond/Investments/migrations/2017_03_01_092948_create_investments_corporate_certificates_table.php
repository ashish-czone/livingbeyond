<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsCorporateCertificatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_corporate_certificates', function (Blueprint $table) {
            $table->increments('certificate_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->string('certificate_number', 50)->nullable();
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
        Schema::dropIfExists('investments_corporate_certificates');
    }
}
