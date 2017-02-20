<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDematAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('demat_accounts', function (Blueprint $table) {
            $table->increments('demat_account_id');
            $table->integer('financial_account_id');
            $table->string('depository',80);
            $table->string('depository_participant',50);
            $table->string('depository_participant_id',50);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('demat_accounts');
    }
}
