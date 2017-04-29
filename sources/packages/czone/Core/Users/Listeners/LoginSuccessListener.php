<?php

namespace Czone\Core\Users\Listeners;

use Illuminate\Auth\Events\Login;

class LoginSuccessListener
{

    public function handle(Login $event){
        $event->user->last_logged_in = new \DateTime();
        $event->user->save();
    }
}