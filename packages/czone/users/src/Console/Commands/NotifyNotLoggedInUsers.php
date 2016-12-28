<?php

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 28/12/16
 * Time: 4:25 PM
 */
class NotifyNotLoggedInUsers extends \Illuminate\Console\Command
{

    public function handle(){
        event(new \Czone\Users\Events\NotLoggedInEvent($users, ['duration' => 15]));
    }
}