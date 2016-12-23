<?php

namespace Czone\Users;;

use Illuminate\Support\ServiceProvider;

class UsersServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/views', 'users');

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
        $this->app->make('Czone\Users\Controllers\LoginController');
        $this->app->make('Czone\Users\Controllers\SignUpController');
        $this->app->make('Czone\Users\Controllers\WelcomeController');
        $this->app->make('Czone\Users\Controllers\UsersController');
        $this->app->make('Czone\Users\Controllers\ResetPasswordController');
    }
}
