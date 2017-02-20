<?php

namespace Czone\Core\Notifications;

abstract class AbstractEvent{

    public function getChannels(){
        return [];
    }

    public function getData(){
        return [];
    }

    public function getAlias(){
        return '';
    }
}