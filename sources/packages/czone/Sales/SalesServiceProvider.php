<?php

namespace Czone\Sales;

use Czone\Sales\Orders\OrderServiceProvider;
use Czone\Sales\Payments\PaymentServiceProvider;

use Illuminate\Support\ServiceProvider;

class SalesServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {


        $this->app->register(OrderServiceProvider::class);
        $this->app->register(PaymentServiceProvider::class);

    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {

    }
}
