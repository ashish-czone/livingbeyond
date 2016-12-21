<?php

namespace Czone\Authentication;;

use Illuminate\Support\ServiceProvider;

class AuthenticationServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/views', 'authentication');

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

        $this->publishes([
            __DIR__ . '/migrations' => $this->app->databasePath() . '/migrations'
        ], 'migrations');


    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        include __DIR__.'/routes.php';
        $this->app->make('Czone\Authentication\Controllers\AuthenticationController');
        $this->app->make('Czone\Authentication\Controllers\RoleController');
        $this->app->make('Czone\Authentication\Controllers\PermissionController');
        $this->app->make('Czone\Authentication\Controllers\PermissionGroupController');
        $this->app->make('Czone\Authentication\Controllers\RolePermissionController');
        $this->app->make('Czone\Authentication\Controllers\UserRolesController');
    }
}
