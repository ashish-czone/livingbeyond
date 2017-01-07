<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\Notification;
use Czone\Users\Events\NotLoggedInEvent;

class NotLoggedInEventListener
{
    protected $_notification;

    public function __construct(Notification $notification){
        $this->_notification = $notification;
    }

    public function handle(NotLoggedInEvent $event){


        $users = $event->getUsers();
        $data = $event->getData();
        $channels = $event->getChannels();
        $alias = $event->getAlias();

        foreach($users as $user){
            $placeholders = $user->getPlaceholders();
            $data = array_merge($placeholders, $data);
            $this->_notification->send($user, $data, $channels, $alias);
        }

    }
}