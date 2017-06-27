<?php

namespace Czone\Core\Users\Listeners;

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
        //$currentdatetime    =   new \DateTime();
        $event->user->last_logged_in = new \DateTime();
       /* $event->user->next_login = $event->user->revisit_interval?$currentdatetime->modify('+'.$event->user->revisit_interval.' day'):NULL;*/
        $event->user->save();

        $subscriber =   $this->_subscriptionService->isActiveSubscriber($event->user->id);

        if(!$subscriber)
        {
            UserRole::where('user_id', '=', $event->user->id)->delete();
        }

    }
}