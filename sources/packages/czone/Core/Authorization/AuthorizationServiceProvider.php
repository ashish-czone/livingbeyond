<?php

namespace Czone\Core\Authorization;

use Czone\Core\Authorization\Models\Role;
use Czone\Core\Authorization\Policies\AuthorizationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthorizationServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        /*$this->app->router->group(['namespace' => 'Czone\Authorization\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });

        $this->loadViewsFrom(__DIR__ . '/views', 'authorization');*/

        Gate::policy(Role::class, AuthorizationPolicy::class);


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
