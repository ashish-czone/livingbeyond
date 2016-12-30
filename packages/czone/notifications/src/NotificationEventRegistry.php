<?php

namespace Czone\Notifications;

class NotificationEventRegistry  {

    static $_events = [];

    public static function addEvent(AbstractNotificationEvent $event){
        self::$_events[] = $event;
    }

    public static function getEvents(){
        return self::$_events;
    }
}