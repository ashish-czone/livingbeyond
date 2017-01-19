<?php

namespace Czone\Orders;

use Illuminate\Support\ServiceProvider;

class OrderServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        $this->app->router->group(['namespace' => 'Czone\Orders\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });
        //-----
        $this->loadViewsFrom(__DIR__.'/views', 'orders');

    }
}