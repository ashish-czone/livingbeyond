<?php

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 28/12/16
 * Time: 4:27 PM
 */
class NotLoggedInEventListener
{

    public function handle(\Czone\Users\Events\NotLoggedInEvent $event){

        Notification::send($event->getUsers(), $event->getData());
    }
}