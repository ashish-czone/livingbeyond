<?php
namespace Czone\Notifications;

interface NotificationEventInterface {

    public function getTemplate($type);

    public function getUsers();
}