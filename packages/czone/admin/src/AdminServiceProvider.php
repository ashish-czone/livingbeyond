<?php

namespace Czone\Admin;

use Illuminate\Support\ServiceProvider;

class AdminServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->router->group(['namespace' => 'Czone\Admin\Controllers'],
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
