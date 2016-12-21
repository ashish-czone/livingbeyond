<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 8/3/16
 * Time: 4:19 PM
 */

namespace Czone\Users\Controllers;
use App\Http\Controllers\Controller;


class WelcomeController extends Controller
{


    public function getAction(){
    

   //        dd(\Auth::user());
        return view('users::users.welcome');
    }

}