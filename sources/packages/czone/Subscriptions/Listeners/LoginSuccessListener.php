<?php

namespace Czone\Subscriptions\Listeners;

use Czone\Core\Authorization\Models\UserRole;
use Czone\Subscriptions\Services\SubscriptionService;
use Illuminate\Auth\Events\Login;

class LoginSuccessListener
{

    protected $_subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->_subscriptionService =   $subscriptionService;
    }

    public function handle(Login $event){

        $subscriber =   $this->_subscriptionService->isActiveSubscriber($event->user->id);

        if(!$subscriber)
        {
            //if not an active subscriber then remove form role table
            UserRole::where('user_id', '=', $event->user->id)->delete();
        }
    }
}