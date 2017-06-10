<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPaymentResponseColumnsSubscriptionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->integer('MerchantRefNo')->nullable();
            $table->integer('PaymentID')->nullable();
            $table->integer('RequestID')->nullable();
            $table->integer('TransactionID')->nullable();
            $table->integer('paymentStatus')->nullable();
            $table->float('Amount')->nullable();
            $table->text('Response')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('MerchantRefNo');
            $table->dropColumn('PaymentID');
            $table->dropColumn('RequestID');
            $table->dropColumn('TransactionID');
            $table->dropColumn('paymentStatus');
            $table->dropColumn('Amount');
            $table->dropColumn('Response');
        });
    }
}
