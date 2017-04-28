<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 28/4/17
 * Time: 5:34 PM
 */

namespace Czone\Core\Users\Listeners;



use Illuminate\Auth\Events\Login;

class LoginSuccessListener
{

    public function handle(Login $event){
        $event->user->last_logged_in = new \DateTime();
        $event->user->save();
    }
}