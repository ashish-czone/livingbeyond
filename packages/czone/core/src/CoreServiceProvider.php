<?php

namespace Czone\Core;

use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->router->group(['namespace' => 'Czone\Core\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });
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
