<?php

namespace Czone\Context\Controllers;

use App\Http\Controllers\Controller;


class ContextController extends Controller
{



    public function __construct()
    {
        // Apply the jwt.auth middleware to all methods in this controller
        // except for the authenticate method. We don't want to prevent
        // the user from retrieving their token if they don't already have it
        // $this->middleware('jwt.auth', ['except' => ['authenticate']]);
    }


    public function index()
    {
        //return "Hello, this side context controller";
        return view('context::index');
    }

}
