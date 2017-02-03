<?php

namespace Czone\Clients\Listeners;
use Czone\Clients\Events\ClientCreatedEvent;
use Czone\Notifications\EventNotification;
use Notification;

class ClientCreatedEventListener
{
    public function handle(ClientCreatedEvent $event)
    {
        $users=$event->getUsers();
        $event->setData(array_merge($users->getPlaceholders(), $event->getData()));
        Notification::send($users, new EventNotification($event));
    }
}