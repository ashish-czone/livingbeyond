<?php

namespace Beyond\UserDetails;

use Illuminate\Support\ServiceProvider;

class UserDetailsServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        $this->app->router->group(['namespace' => 'Beyond\UserDetails\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });

        $this->loadViewsFrom(__DIR__.'/views','userDetails');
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
