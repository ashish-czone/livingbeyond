<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\FrontendController;


class HomeController extends FrontendController
{


    public function index(){

        return view('theme.home');
    }

    public function showAboutUs(){

        return view('theme.about');
    }

    public function showFaq(){

        return view('theme.faq');
    }

    public function showContact(){

        return view('theme.contact');
    }

}