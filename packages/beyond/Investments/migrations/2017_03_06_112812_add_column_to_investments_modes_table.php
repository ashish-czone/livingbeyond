<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnToInvestmentsModesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('investments_modes', function (Blueprint $table) {
            $table->string('online_account_type', 45)->nullable();
            $table->string('physical_account_type', 45)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('investments_modes', function (Blueprint $table) {
            $table->dropColumn('online_account_type');
            $table->dropColumn('physical_account_type');
        });
    }
}
