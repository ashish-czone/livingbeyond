<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\EventNotification;
use Czone\Users\Events\SignUpSendOtpEvent;
use Notification;

class SignUpSendOtpEventListener
{
    protected $_notification;

    public function __construct(Notification $notification){
        $this->_notification = $notification;
    }

    public function handle(SignUpSendOtpEvent $event){

        $user = $event->getUsers();
        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));

    }
}