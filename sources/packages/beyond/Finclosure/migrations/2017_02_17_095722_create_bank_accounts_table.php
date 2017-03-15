<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBankAccountsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->increments('bank_account_id');
            $table->integer('financial_account_id');
            $table->string('name',80)->nullable();
            $table->string('address',150)->nullable();
            $table->string('contact',10)->nullable();
            $table->string('email')->nullable();
            $table->string('ifsc',30)->nullable();
            $table->string('account_type',25)->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bank_accounts');
    }
}
