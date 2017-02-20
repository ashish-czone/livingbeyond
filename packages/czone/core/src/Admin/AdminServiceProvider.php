<?php

namespace Czone\Core\Admin;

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
        /*$this->app->router->group(['namespace' => 'Czone\Admin\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });
        $this->loadViewsFrom(__DIR__.'/views', 'admin');*/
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
