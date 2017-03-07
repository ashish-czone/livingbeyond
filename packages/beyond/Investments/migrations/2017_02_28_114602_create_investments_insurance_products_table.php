<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsInsuranceProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_insurance_products', function (Blueprint $table) {
            $table->increments('insurance_product_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->string('insurance_company_name', 50)->nullable();
            $table->string('insured_name', 50)->nullable();
            $table->string('policy_type', 50)->nullable();
            $table->string('policy_number', 50)->nullable();
            $table->date('policy_commencement_date')->nullable();
            $table->float('sum_assured')->nullable();
            $table->string('issuing_branch_address', 50)->nullable();
            $table->integer('service_provider_personnel')->comment('foregin key of financial accounts table')->nullable();
            $table->string('agent_name', 50)->nullable();
            $table->string('agent_code', 50)->nullable();
            $table->string('agent_contact', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_insurance_products');
    }
}
