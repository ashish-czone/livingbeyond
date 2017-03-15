<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsOthersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_others', function (Blueprint $table) {
            $table->increments('other_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->string('type_of_investment', 50)->nullable();
            $table->string('investor_name', 50)->nullable();
            $table->string('document_number', 50)->nullable();
            $table->float('amount')->nullable();
            $table->date('date_of_maturity')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_others');
    }
}
