<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

class CreateTableSubscriptions extends Migration
{
    /**
     * Running the migration without publishing
     * php artisan migrate --path=packages/czone/subscriptions/src/migrations
     *
     */
    public function up()
    {
        Schema::create('subscriptions', function ($table) {
            $table->increments('subscription_id');
            $table->integer('subscription_type_id');
            $table->integer('user_id');
            $table->dateTime('starting_from');
            $table->dateTime('expiring_at')->nullable();
            $table->text('remarks')->nullable();
            $table->integer('created_by');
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
        Schema::dropIfExists('subscriptions');
    }
}
