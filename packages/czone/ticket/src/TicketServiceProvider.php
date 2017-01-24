<?php

namespace Czone\Ticket;;

use Czone\Ticket\Models\Ticket;
use Czone\Authorization\Policies\TicketPolicy;
use Illuminate\Support\Facades\Gate;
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
        $this->app->router->group(['namespace' => 'Czone\Ticket\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });

        $this->loadViewsFrom(__DIR__.'/views', 'ticket');
        $this->loadViewsFrom(__DIR__.'/admin/views', 'ticket');

        Gate::policy(Ticket::class, TicketPolicy::class);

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
                'title' => 'Manage Tickets',
                'route_alias' => 'admin.ticket',
                'route_url' => route('admin.ticket'),
                'icon' => 'fa-sticky-note-o',
                'children' => array(
                ),
            ),
        );
        return $menu_array;
    }
}
