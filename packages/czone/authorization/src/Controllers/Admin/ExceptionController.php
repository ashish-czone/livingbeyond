<?php

namespace Czone\Authorization\Controllers\Admin;

use App\Http\Controllers\Controller;
use DB;

class ExceptionController extends Controller
{
    public function index($message = null){

        return view('authorization::exception.authorization_exception', compact('message'));
    }
}