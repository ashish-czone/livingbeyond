<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\FrontendController;


class HomeController extends FrontendController
{


    public function index(){

        return view('theme.home');
    }

}