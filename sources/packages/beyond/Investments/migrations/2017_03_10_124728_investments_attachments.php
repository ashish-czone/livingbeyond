<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InvestmentsAttachments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investments_attachments', function (Blueprint $table) {
            $table->increments('attachment_id');
            $table->integer('investment_id')->comment('foreign key of investment table');
            $table->integer('document_id')->comment('foreign key of document table');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investments_attachments');
    }
}
