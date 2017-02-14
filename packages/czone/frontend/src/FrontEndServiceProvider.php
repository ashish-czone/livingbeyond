<?php

namespace Czone\FrontEnd;;

use Illuminate\Support\ServiceProvider;

class FrontEndServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
       /* $this->app->router->group(['namespace' => 'Czone\FrontEnd\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });

        $this->loadViewsFrom(__DIR__.'/views', 'frontend');*/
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
