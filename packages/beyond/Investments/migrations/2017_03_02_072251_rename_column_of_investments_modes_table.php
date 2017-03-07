<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RenameColumnOfInvestmentsModesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('investments_modes', function (Blueprint $table) {
            $table->renameColumn('other', 'stored_other');
            $table->renameColumn('financial_account_id', 'financial_account');
            $table->renameColumn('consultant_id', 'consultant');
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
            $table->renameColumn('stored_other', 'other');
            $table->renameColumn( 'financial_account', 'financial_account_id');
            $table->renameColumn('consultant', 'consultant_id');
        });
    }
}
