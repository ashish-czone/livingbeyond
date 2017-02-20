<?php

namespace Czone\Core\Media;
use Illuminate\Support\ServiceProvider;

class MediaServiceProvider extends ServiceProvider {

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

        /*$this->app->router->group(['namespace' => 'Czone\Media\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });*/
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