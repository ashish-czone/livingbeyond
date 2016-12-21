<?php

namespace Czone\Contact;;

use Illuminate\Support\ServiceProvider;

class ContactServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/views', 'contact');

      /*  $this->publishes([
            __DIR__.'/views' => base_path('resources/views/czone/contact'),
        ]);*/

        $this->publishes([
            __DIR__ . '/migrations' => $this->app->databasePath() . '/migrations'
        ], 'migrations');


        $this->publishes([
            __DIR__.'/css' => public_path('css'),
        ], 'public');
        $this->publishes([
            __DIR__.'/js' => public_path('js'),
        ], 'public');

    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        include __DIR__.'/routes.php';
        $this->app->make('Czone\Contact\Controllers\ContactController');
    }
}
