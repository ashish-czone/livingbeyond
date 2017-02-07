<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\EventNotification;
use Czone\Users\Events\ResetPasswordEmailEvent;
use Notification;

class ResetPasswordEmailEventListener
{

    public function handle(ResetPasswordEmailEvent $event){

        $user = $event->getUsers();
        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));

    }
}