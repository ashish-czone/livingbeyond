<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\Notification;
use Czone\Users\Events\NotLoggedInEvent;

class SignUpSendOtpEventListener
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
            $this->_notification->send($user, $data, $channels, $alias);
        }

    }
}