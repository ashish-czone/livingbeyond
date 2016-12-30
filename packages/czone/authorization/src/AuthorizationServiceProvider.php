<?php

namespace Czone\Authorization;
;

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
        $this->loadViewsFrom(__DIR__ . '/views', 'authorization');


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
        include __DIR__ . '/routes.php';
        $this->app->make('Czone\Authorization\Controllers\Admin\AuthorizationController');
        $this->app->make('Czone\Authorization\Controllers\Admin\RoleController');
        $this->app->make('Czone\Authorization\Controllers\Admin\PermissionController');
        $this->app->make('Czone\Authorization\Controllers\Admin\PermissionGroupController');
        $this->app->make('Czone\Authorization\Controllers\Admin\RolePermissionController');
        $this->app->make('Czone\Authorization\Controllers\Admin\UserRolesController');
    }

    protected function menu()
    {

        $menu_array = array(

            array(
                'title' => 'Manage Authorization',
                'route_alias' => 'role.list',
                'route_url' => '#',
                'icon' => 'fa-cog',
                'children' => array(
                    array(
                        'title' => 'Roles',
                        'icon' => '',
                        'route_alias' => 'role.list',
                        'route_url' => route('role.list')),
                    array(
                        'title' => 'User Roles',
                        'icon' => '',
                        'route_alias' => 'userRoles.list',
                        'route_url' => route('userRoles.list')),
                    array(
                        'title' => 'Groups',
                        'icon' => '',
                        'route_alias' => 'permissionGroup.list',
                        'route_url' => route('permissionGroup.list')),
                    array(
                        'title' => 'Permissions',
                        'icon' => '',
                        'route_alias' => 'permission.list',
                        'route_url' => route('permission.list')),
                    array(
                        'title' => 'Role Permissions',
                        'icon' => '',
                        'route_alias' => 'rolePermission.list',
                        'route_url' => route('rolePermission.list')),

                ),
            ),

        );

        return $menu_array;
    }
}
