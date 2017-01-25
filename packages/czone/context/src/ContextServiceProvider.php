<?php

namespace Czone\Context;
use Illuminate\Support\ServiceProvider;
use Czone\Menu\Models\Menu;

class ContextServiceProvider extends ServiceProvider {

    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        $this->app->router->group(['namespace' => 'Czone\Context\controllers'],
            function(){
                require __DIR__.'/routes.php';
            });

        $this->loadMigrationsFrom(__DIR__.'/migrations');
        //-----
        $this->loadViewsFrom(__DIR__.'/views', 'context');
     //   $this->loadViewsFrom(__DIR__.'/admin/views', 'context');


        //-------
        $menu_items = self::menu();
        Menu::addItems($menu_items);
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {

    }


    protected function menu()
    {

        $menu_array = array(
            array(
                'title' => 'Context',
                'route_alias' => 'context',
                'route_url' => route('context'),
                'icon' => 'fa-sticky-note-o',
                'children' => array(
                ),
            ),
        );
        return $menu_array;
    }
}