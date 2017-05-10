<?php

namespace Czone\Core\Users;

use Czone\Core\Notifications\NotificationEventRegistry;
use Czone\Core\Users\Models\User;
use Czone\Core\Users\Policies\UserPolicy;
use Faker\Provider\cs_CZ\DateTime;
use Illuminate\Auth\Events\Authenticated;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class UsersServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        Event::listen(\Czone\Core\Users\Events\NotLoggedInEvent::class,
            \Czone\Core\Users\Listeners\NotLoggedInEventListener::class
            );

        Event::listen(\Czone\Core\Users\Events\BirthdayReminderEvent::class,
            \Czone\Core\Users\Listeners\BirthdayReminderEventListener::class
            );

        Event::listen(\Czone\Core\Users\Events\SignUpSendOtpEvent::class,
            \Czone\Core\Users\Listeners\SignUpSendOtpEventListener::class
            );

        Event::listen(\Czone\Core\Users\Events\SignUpEmailVerificationCodeEvent::class,
            \Czone\Core\Users\Listeners\SignUpEmailVerificationCodeEventListener::class
        );

        Event::listen(\Czone\Core\Users\Events\SignUpMobileVerificationCodeEvent::class,
            \Czone\Core\Users\Listeners\SignUpMobileVerificationCodeEventListener::class
        );

        Event::listen(\Czone\Core\Users\Events\ResetPasswordEmailEvent::class,
            \Czone\Core\Users\Listeners\ResetPasswordEmailEventListener::class
        );

        Event::listen(\Czone\Core\Users\Events\SignUpCompletionEvent::class,
            \Czone\Core\Users\Listeners\SignUpCompletionEventListener::class
        );

        Event::listen(\Czone\Core\Users\Events\LoginFinalAlertEvent::class,
            \Czone\Core\Users\Listeners\LoginFinalAlertEventListener::class
        );

        Event::listen(\Czone\Core\Users\Events\UserExpiredEvent::class,
            \Czone\Core\Users\Listeners\UserExpiredEventListener::class
        );

        Gate::policy(User::class, UserPolicy::class);

        // below code update the last logged in column in users table
        Event::listen(Login::class, \Czone\Core\Users\Listeners\LoginSuccessListener::class);
        Event::listen(Authenticated::class, \Czone\Core\Users\Listeners\AuthenticatedListener::class);
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {

        $this->mergeConfigFrom(
            __DIR__.'/config/users.php', 'users'
        );

    }


}
