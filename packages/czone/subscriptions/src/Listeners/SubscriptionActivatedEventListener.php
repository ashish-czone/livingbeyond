<?php

namespace Czone\Subscriptions\Listeners;

use Czone\Core\Notifications\EventNotification;
use Czone\Subscriptions\Events\SubscriptionActivatedEvent;
use Notification;

class SubscriptionActivatedEventListener
{

    public function handle(SubscriptionActivatedEvent $event){

        $user = $event->getUsers();
        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));

    }
}