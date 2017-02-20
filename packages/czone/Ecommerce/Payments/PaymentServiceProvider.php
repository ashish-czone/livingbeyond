<?php

namespace Czone\Ecommerce\Payments;

use Illuminate\Support\ServiceProvider;

class PaymentServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('\Czone\Payments\GatewayInterface','\Czone\Payments\Gateways\Simple\SimpleGateway');
    }
}