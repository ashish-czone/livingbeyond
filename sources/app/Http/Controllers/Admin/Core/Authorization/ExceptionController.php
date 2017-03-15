<?php
namespace App\Http\Controllers\Admin\Core\Authorization;

use App\Http\Controllers\AdminController;

use DB;

class ExceptionController extends AdminController
{
    public function index($message){

        return view('core.authorization.exception.authorization_exception', compact('message'));
    }
}