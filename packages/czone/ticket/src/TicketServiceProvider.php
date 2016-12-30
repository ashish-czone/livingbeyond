<?php

namespace Czone\Ticket;;

use Illuminate\Support\ServiceProvider;
use Czone\Menu\Models\Menu;


class TicketServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/views', 'ticket');
        $this->loadViewsFrom(__DIR__.'/admin/views', 'ticket');

      /*  $this->publishes([
            __DIR__.'/views' => base_path('resources/views/czone/contact'),
        ]);*/

       /* $this->publishes([
            __DIR__ . '/migrations' => $this->app->databasePath() . '/migrations'
        ], 'migrations');


        $this->publishes([
            __DIR__.'/css' => public_path('css'),
        ], 'public');
        $this->publishes([
            __DIR__.'/js' => public_path('js'),
        ], 'public');*/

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
        include __DIR__.'/routes.php';
        $this->app->make('Czone\Ticket\Controllers\TicketController');
        $this->app->make('Czone\Ticket\Controllers\Admin\TicketController');
    }

    protected function menu()
    {



        $menu_array = array(

            array(
                'title' => 'Manage Ticket',
                'route_alias' => 'admin.ticket',
                'route_url' => route('admin.ticket'),
                'icon' => 'fa-table',
                'children' => array(

                ),
            ),

        );


        return $menu_array;
    }
}
