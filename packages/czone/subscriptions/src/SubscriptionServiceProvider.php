<?php

namespace Czone\Subscriptions;
use Illuminate\Support\ServiceProvider;
use Czone\Menu\Models\Menu;

class SubscriptionServiceProvider extends ServiceProvider {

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

        $this->app->router->group(['namespace' => 'Czone\Subscriptions\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });
        //-----
        $this->loadViewsFrom(__DIR__.'/views', 'subscriptions');
        $this->loadViewsFrom(__DIR__.'/admin/views', 'subscriptions');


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
                'title' => 'Plan & Subscriptions',
                'route_alias' => null,
                'route_url' => null,
                'icon' => 'fa-balance-scale',
                'children' => array(
                    array(
                        'title' => 'Subscription Types',
                        'icon' => 'fa-sliders',
                        'route_alias' => 'admin.subscriptionType.index',
                        'route_url' => route('admin.subscriptionType.index')
                    ),
                    array(
                        'title' => 'User Subscriptions',
                        'icon' => 'fa-users',
                        'route_alias' => 'admin.subscription.index',
                        'route_url' => route('admin.subscription.index')
                    ),

                ),
            ),

        );

        return $menu_array;
    }
}