<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\Notification;
use Czone\Users\Events\NotLoggedInEvent;

class SignUpSendOtpEventListener
{

    public function handle(NotLoggedInEvent $event){

        $users = $event->getUsers();
        $data = $event->getData();
        $channels = $event->getChannels();
        $alias = $event->getAlias();

        foreach($users as $user){
            Notification::send($user, $data, $channels, $alias);
        }

    }
}