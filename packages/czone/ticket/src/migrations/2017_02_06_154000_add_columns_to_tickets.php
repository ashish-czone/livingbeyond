<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

class AddColumnsToTickets extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tickets', function ($table) {
            $table->integer('user_id')->nullable();
            $table->string('title')->nullable();
            $table->integer('ticketable_id')->nullable();
            $table->string('ticketable_type')->nullable();
            $table->tinyInteger('closed')->default(0);
            $table->string('priority')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tickets', function ($table) {
            $table->dropColumn('ticketable_id');
            $table->dropColumn('ticketable_type');
            $table->dropColumn('closed');
            $table->dropColumn('priority');
        });
    }
}
