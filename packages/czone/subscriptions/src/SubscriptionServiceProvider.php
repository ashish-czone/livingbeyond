<?php

namespace Czone\Subscriptions;
use Czone\Subscriptions\Models\Subscription;
use Czone\Subscriptions\Models\SubscriptionType;
use Czone\Subscriptions\Policies\SubscriptionPolicy;
use Czone\Subscriptions\Policies\SubscriptionTypePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Czone\Menu\Models\Menu;
use Illuminate\Support\Facades\Event;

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

       /* $this->app->router->group(['namespace' => 'Czone\Subscriptions\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });*/
        //-----
        $this->loadViewsFrom(__DIR__.'/views', 'subscriptions');

        Event::listen(\Czone\Subscriptions\Events\SubscriptionActivatedEvent::class,
            \Czone\Subscriptions\Listeners\SubscriptionActivatedEventListener::class
        );

        Event::listen(\Czone\Subscriptions\Events\SubscriptionActivationErrorEvent::class,
            \Czone\Subscriptions\Listeners\SubscriptionActivationErrorEventListener::class
        );

        Event::listen(\Czone\Subscriptions\Events\SubscriptionExpiringEvent::class,
            \Czone\Subscriptions\Listeners\SubscriptionExpiringEventListener::class
        );

        Gate::policy(Subscription::class, SubscriptionPolicy::class);
        Gate::policy(SubscriptionType::class, SubscriptionTypePolicy::class);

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

            /*array(
                'title' => 'Plan & Subscriptions',
                'route_alias' => null,
                'route_url' => null,
                'icon' => 'fa-balance-scale',
                'children' => array(
                    array(
                        'title' => 'User Subscriptions',
                        'icon' => 'fa-users',
                        'route_alias' => 'admin.subscription.index',
                        'route_url' => route('admin.subscription.index')
                    ),
                    array(
                        'title' => 'Subscription Types',
                        'icon' => 'fa-sliders',
                        'route_alias' => 'admin.subscriptionType.index',
                        'route_url' => route('admin.subscriptionType.index')
                    )

                ),
            ),*/

        );

        return $menu_array;
    }
}