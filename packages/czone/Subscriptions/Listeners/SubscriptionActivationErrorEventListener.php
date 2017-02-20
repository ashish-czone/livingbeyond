<?php

namespace Czone\Subscriptions\Listeners;

use Czone\Core\Notifications\EventNotification;
use Czone\Subscriptions\Events\SubscriptionActivationErrorEvent;
use Notification;

class SubscriptionActivationErrorEventListener
{

    public function handle(SubscriptionActivationErrorEvent $event){

        $user = $event->getUsers();
        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));

    }
}