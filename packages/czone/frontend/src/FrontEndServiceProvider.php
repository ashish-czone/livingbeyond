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

    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        include __DIR__.'/routes.php';
        //$this->app->make('Czone\Admin\Controllers\LoginController');
    }
}
