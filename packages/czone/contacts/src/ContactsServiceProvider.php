<?php

namespace Czone\Contacts;

use Czone\Menu\Models\Menu;

use Illuminate\Support\ServiceProvider;

class ContactsServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->router->group(['namespace' => 'Czone\Contacts\Controllers'],
            function(){
                include __DIR__.'/routes.php';
            });

        $this->loadMigrationsFrom(__DIR__.'/migrations');

        $this->loadViewsFrom(__DIR__.'/views', 'contacts');
        $this->loadViewsFrom(__DIR__.'/admin/views', 'contacts');
        //-------
        $menu_items = self::menu();
        Menu::addItems($menu_items);

    }

    /**
     * Register the application services.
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
                'title' => 'Contacts',
                'route_alias' => 'contacts',
                'route_url' => route('contacts'),
                'icon' => 'fa-sticky-note-o',
                'children' => array(
                ),
            ),
        );
        return $menu_array;
    }
}
