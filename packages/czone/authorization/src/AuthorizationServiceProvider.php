<?php

namespace Czone\Authorization;;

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
        $this->loadViewsFrom(__DIR__.'/views', 'authorization');

/*
        $this->publishes([
            __DIR__.'/views' => base_path('resources/views/czone/contact_us'),
        ]);

        $this->publishes([
            __DIR__.'/css' => public_path('css'),
        ], 'public');
        $this->publishes([
            __DIR__.'/js' => public_path('js'),
        ], 'public');*/

      /*  $this->publishes([
            __DIR__ . '/migrations' => $this->app->databasePath() . '/migrations'
        ], 'migrations');*/


    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        include __DIR__.'/routes.php';
        $this->app->make('Czone\Authorization\Controllers\Admin\AuthorizationController');
        $this->app->make('Czone\Authorization\Controllers\Admin\RoleController');
        $this->app->make('Czone\Authorization\Controllers\Admin\PermissionController');
        $this->app->make('Czone\Authorization\Controllers\Admin\PermissionGroupController');
        $this->app->make('Czone\Authorization\Controllers\Admin\RolePermissionController');
        $this->app->make('Czone\Authorization\Controllers\Admin\UserRolesController');
    }
}
