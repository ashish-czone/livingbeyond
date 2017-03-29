<?php

namespace Beyond\Documents\Listners;
use Beyond\Documents\Events\DocumentShareEvent;
use Czone\Core\Notifications\EventNotification;
use Notification;

class DocumentShareEventListener
{
    public function handle(DocumentShareEvent $event)
    {
        $users=$event->getUsers();
        $event->setData(array_merge($users->getPlaceholders(), $event->getData()));
        Notification::send($users, new EventNotification($event));
    }
}