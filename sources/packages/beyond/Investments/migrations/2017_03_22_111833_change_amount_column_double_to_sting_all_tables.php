<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeAmountColumnDoubleToStingAllTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('investments_fixed_deposits', function (Blueprint $table) {
            $table->string('amount', 25)->nullable()->change();
        });

        Schema::table('investments_national_savings_certificates', function (Blueprint $table) {
            $table->string('amount', 25)->nullable()->change();
        });

        Schema::table('investments_recurring_deposits', function (Blueprint $table) {
            $table->string('amount', 25)->nullable()->change();
        });

        Schema::table('investments_others', function (Blueprint $table) {
            $table->string('amount', 25)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('investments_fixed_deposits', function (Blueprint $table) {
            $table->float('amount')->nullable()->change();
        });

        Schema::table('investments_national_savings_certificates', function (Blueprint $table) {
            $table->float('amount')->nullable()->change();
        });

        Schema::table('investments_recurring_deposits', function (Blueprint $table) {
            $table->float('amount')->nullable()->change();
        });

        Schema::table('investments_others', function (Blueprint $table) {
            $table->float('amount')->nullable()->change();
        });
    }
}
