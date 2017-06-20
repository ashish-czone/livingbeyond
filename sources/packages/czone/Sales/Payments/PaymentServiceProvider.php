<?php

namespace Czone\Sales\Payments;

use Czone\Sales\Payments\Gateways\Simple\SimpleGateway;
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
        $this->app->bind(GatewayInterface::class, SimpleGateway::class);
    }
}