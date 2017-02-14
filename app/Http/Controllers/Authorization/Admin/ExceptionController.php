<?php
namespace App\Http\Controllers\Authorization\Admin;

use App\Http\Controllers\Controller;
use DB;

class ExceptionController extends Controller
{
    public function index($message){

        return view('authorization.exception.authorization_exception', compact('message'));
    }
}