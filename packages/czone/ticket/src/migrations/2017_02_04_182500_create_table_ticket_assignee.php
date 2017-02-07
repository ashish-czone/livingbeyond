<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableTicketAssignee extends Migration
{
    /**
     * Run the migrations.
     *
     *  php artisan migrate --path=packages/czone/projects/src/migrations

     * @return void
     */
    public function up()
    {
        Schema::create('ticket_assignee', function (Blueprint $table) {
            $table->increments('ticket_assignee_id');
            $table->integer('ticket_id');
            $table->integer('assignee_id');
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
        Schema::drop('ticket_assignee');
    }
}
