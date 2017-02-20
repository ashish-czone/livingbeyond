<?php

namespace App\Http\Controllers;
use View;

class FrontendController extends Controller
{
    public function __construct()
    {
        //--setting up view file path
        //View::addLocation(realpath(base_path('resources/frontend/views')));
    }
}
