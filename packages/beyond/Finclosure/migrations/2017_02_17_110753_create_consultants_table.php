<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConsultantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('consultants', function (Blueprint $table) {
            $table->increments('consultant_id');
            $table->string('service_provider_type',50);
            $table->string('name',35);
            $table->string('designation',35);
            $table->string('regulatory_membership_number',50);
            $table->string('organisation_name',80);
            $table->string('address',80);
            $table->string('mobile',10);
            $table->string('landline',10);
            $table->string('offic_eamil');
            $table->string('personal_email');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('consultants');
    }
}
