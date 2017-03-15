<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

class CreateTableOrders extends Migration
{
    /**
     * Running the migration without publishing
     * php artisan migrate --path=packages/czone/orders/src/migrations
     *
     */
    public function up()
    {
        Schema::create('orders', function ($table) {
            $table->increments('order_id');
            $table->integer('user_id');
            $table->text('description')->nullable();
            $table->decimal('amount', 9, 2)->nullable();
            $table->integer('subscription_type_id');
            $table->timestamps();
        });

        DB::update('ALTER TABLE orders AUTO_INCREMENT = 10000');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
