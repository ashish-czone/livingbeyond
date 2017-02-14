<?php

namespace Czone\Authorization;

use Czone\Authorization\Models\Role;
use Czone\Authorization\Policies\AuthorizationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Czone\Menu\Models\Menu;

class AuthorizationServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        /*$this->app->router->group(['namespace' => 'Czone\Authorization\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });

        $this->loadViewsFrom(__DIR__ . '/views', 'authorization');*/

        Gate::policy(Role::class, AuthorizationPolicy::class);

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

          /*  array(
                'title' => 'Manage Roles',
                'icon' => '',
                'route_alias' => 'role.list',
                'route_url' => route('role.list'),
                'children' => array(
                )
            ),*/

        );

        return $menu_array;
    }
}
