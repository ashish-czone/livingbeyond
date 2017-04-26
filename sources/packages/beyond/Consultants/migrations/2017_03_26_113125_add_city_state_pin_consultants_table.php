<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCityStatePinConsultantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('consultants', function ($table) {
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('pin', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('consultants', function ($table) {
            $table->dropColumn('city');
            $table->dropColumn('state');
            $table->dropColumn('pin');
        });
    }
}
