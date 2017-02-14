<?php

namespace Czone\Notifications;
use Czone\Menu\Models\Menu;
use Czone\Notifications\Models\NotificationTemplate;
use Czone\Notifications\Policies\TemplatePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class NotificationServiceProvider extends ServiceProvider {

    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        /*$this->app->router->group(['namespace' => 'Czone\Notifications\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });*/

       /* $menu_items = self::menu();
        Menu::addItems($menu_items);*/

        $this->loadViewsFrom(__DIR__.'/views', 'templates');

        Gate::policy(NotificationTemplate::class, TemplatePolicy::class);
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/config/services.php', 'services'
        );

        $this->mergeConfigFrom(
            __DIR__.'/config/laravel-fcm-notification.php', 'laravel-fcm-notification'
        );
    }

    protected function menu()
    {
        $menu_array = array(
          /*  array(
                'title' => 'Manage Templates',
                'route_alias' => 'admin.templates',
                'route_url' => route('admin.templates'),
                'icon' => 'fa-table',
                'children' => array(
                ),
            ),*/
        );
        return $menu_array;
    }
}