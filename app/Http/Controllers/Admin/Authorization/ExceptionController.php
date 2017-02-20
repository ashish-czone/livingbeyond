<?php
namespace App\Http\Controllers\Admin\Authorization\Admin;

use App\Http\Controllers\AdminController;

use DB;

class ExceptionController extends AdminController
{
    public function index($message){

        return view('authorization.exception.authorization_exception', compact('message'));
    }
}