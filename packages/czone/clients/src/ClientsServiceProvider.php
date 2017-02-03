<?php

namespace Czone\Clients;
use Czone\Menu\Models\Menu;
use Czone\Clients\Models\Client;
use Czone\Clients\Policies\ClientsPolicies;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Event;

class ClientsServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->router->group(['namespace' => 'Czone\Clients\Controllers'],
            function(){
                include __DIR__.'/routes.php';
            });

        Event::listen(\Czone\Clients\Events\ClientCreatedEvent::class,
            \Czone\Clients\Listeners\ClientCreatedEventListener::class
        );

        $this->loadMigrationsFrom(__DIR__.'/Migrations');

        $this->loadViewsFrom(__DIR__.'/Views', 'clients');
        $this->loadViewsFrom(__DIR__.'/Admin/Views', 'clients');

        $this->publishes([
            __DIR__.'/Assets/js' => public_path('czone/clients'),
        ], 'public');

        Gate::policy( Client::class, ClientsPolicies::class);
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
        //
    }

    protected function menu()
    {

        $menu_array = array(
            array(
                'title' => 'Clients',
                'route_alias' => 'clients',
                'route_url' => route('admin.clients.index'),
                'icon' => 'fa-meh-o',
                'children' => array(
                ),
            ),
        );
        return $menu_array;
    }
}
