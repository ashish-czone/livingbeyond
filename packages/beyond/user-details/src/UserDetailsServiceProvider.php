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
