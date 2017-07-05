<?php

namespace Czone\Core\Users\Listeners;


use Czone\Core\Notifications\EventNotification;
use Czone\Core\Users\Events\NotLoggedInEvent;
use Czone\Core\Users\Events\UserExpiredEvent;
use Notification;


class NotLoggedInEventListener
{

    public function handle(NotLoggedInEvent $event){

        $user = $event->getUsers();


         Notification::send($user, new EventNotification($event));

    }
}