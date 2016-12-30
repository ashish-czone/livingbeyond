<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\Notification;
use Czone\Users\Events\NotLoggedInEvent;

class NotLoggedInEventListener
{

    public function handle(NotLoggedInEvent $event){


        Notification::send($event->getUsers(), $event->getData());
    }
}