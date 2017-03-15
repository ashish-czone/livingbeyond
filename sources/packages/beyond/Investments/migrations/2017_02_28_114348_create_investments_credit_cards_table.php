<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvestmentsCreditCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_credit_cards', function (Blueprint $table) {
            $table->increments('credit_card_id');
            $table->integer('investment_id')->comment('foregin key of investments table');
            $table->integer('issuer_bank')->comment('foregin key of financial accounts table')->nullable();
            $table->string('issuer_other_bank', 80)->nullable();
            $table->string('other_bank', 50)->nullable();
            $table->string('credit_card_number', 50)->nullable();
            $table->string('card_type', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_credit_cards');
    }
}
