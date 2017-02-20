<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

class CreateTableSubscriptionTypes extends Migration
{
    /**
     * Running the migration without publishing
     * php artisan migrate --path="packages/czone/subscriptions/src/migrations"
     *
     */
    public function up()
    {
        Schema::create('subscription_types', function ($table) {
            $table->increments('subscription_type_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('duration_type');
            $table->integer('duration');
            $table->decimal('amount', 9, 2)->nullable();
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
        Schema::dropIfExists('subscription_types');
    }
}
