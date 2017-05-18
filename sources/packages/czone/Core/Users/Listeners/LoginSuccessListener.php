<?php

namespace Czone\Core\Users\Listeners;

use Illuminate\Auth\Events\Login;

class LoginSuccessListener
{

    public function handle(Login $event){
        //$currentdatetime    =   new \DateTime();
        $event->user->last_logged_in = new \DateTime();
       /* $event->user->next_login = $event->user->revisit_interval?$currentdatetime->modify('+'.$event->user->revisit_interval.' day'):NULL;*/
        $event->user->save();
    }
}