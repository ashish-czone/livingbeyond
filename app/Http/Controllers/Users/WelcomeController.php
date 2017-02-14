<?php

namespace App\Http\Controllers\Users;
use App\Http\Controllers\Controller;


class WelcomeController extends Controller
{


    public function getAction(){


   //        dd(\Auth::user());
        return view('users.welcome');
    }

}