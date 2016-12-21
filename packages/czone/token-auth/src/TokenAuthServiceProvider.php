<?php

namespace Czone\TokenAuth;;

use Illuminate\Support\ServiceProvider;

class TokenAuthServiceProvider extends ServiceProvider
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
        $this->app->make('Czone\TokenAuth\Controllers\AuthenticateController');
    }
}
