<?php

namespace Czone\Subscriptions;
use Czone\Core\Users\Events\SignUpCompletionEvent;
use Czone\Subscriptions\Events\SubscriptionExpiredEvent;
use Czone\Subscriptions\Listeners\LoginSuccessListener;
use Czone\Subscriptions\Listeners\SignUpCompletionEventListener;
use Czone\Subscriptions\Listeners\SubscriptionExpiredEventListener;
use Czone\Subscriptions\Models\Subscription;
use Czone\Subscriptions\Models\SubscriptionType;
use Czone\Subscriptions\Policies\SubscriptionPolicy;
use Czone\Subscriptions\Policies\SubscriptionTypePolicy;
use Doctrine\DBAL\Events;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;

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

        Event::listen(SubscriptionExpiredEvent::class, SubscriptionExpiredEventListener::class);

        Event::listen(Login::class, LoginSuccessListener::class);

        //Event::listen(SignUpCompletionEvent::class, SignUpCompletionEventListener::class);


        Gate::policy(Subscription::class, SubscriptionPolicy::class);
        Gate::policy(SubscriptionType::class, SubscriptionTypePolicy::class);



        $this->mergeConfigFrom(
            __DIR__.'/Config/subscription_config.php', 'subscription_config'
        );

    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {

    }



}