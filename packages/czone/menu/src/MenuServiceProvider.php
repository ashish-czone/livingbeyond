<?php

namespace Czone\Menu;;

use Illuminate\Support\ServiceProvider;
use Czone\Menu\Models\Menu;

class MenuServiceProvider extends ServiceProvider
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
        $this->app->make('Czone\Menu\Controllers\MenuController');
    }
}
