<?php

namespace Czone\Users\Listeners;


class NotLoggedInEventListener
{

    public function handle(\Czone\Users\Events\NotLoggedInEvent $event){

        Notification::send($event->getUsers(), $event->getData());
    }
}