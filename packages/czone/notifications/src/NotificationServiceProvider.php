<?php

namespace Czone\Notifications;
use Illuminate\Support\ServiceProvider;

class NotificationServiceProvider extends ServiceProvider {

    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        $this->app->router->group(['namespace' => 'Czone\Notifications\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {

    }
}