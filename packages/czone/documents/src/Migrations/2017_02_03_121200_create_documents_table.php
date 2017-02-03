<?php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDocumentsTable extends Migration
{
    protected $primaryKey = 'document_id';

    public function up()
    {
        Schema::create('documents',function(Blueprint $table){
            $table->increments('document_id');
            $table->string('type',25);
            $table->string('title',255);
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('documents');
    }
}