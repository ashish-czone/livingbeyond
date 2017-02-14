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
      /*  $this->app->router->group(['namespace' => 'Czone\Menu\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });*/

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
