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
            $table->integer('user_id');
            $table->string('service_provider', 50);
            $table->string('name', 50)->nullable();
            $table->string('designation', 50)->nullable();
            $table->string('regulatory_membership_number',35)->nullable();
            $table->string('organisation_name', 50)->nullable();
            $table->string('office_address', 80)->nullable();
            $table->string('mobile', 10)->nullable();
            $table->string('landline', 10)->nullable();
            $table->string('office_email')->nullable();
            $table->string('personal_email')->nullable();
            $table->timestamps();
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
