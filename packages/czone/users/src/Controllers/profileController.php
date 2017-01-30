<?php
namespace Czone\Users\Controllers;

use App\Http\Controllers\Controller;

class profileController extends Controller
{
    public function index(){

        $user = \Auth::user();

        return view('users::myprofile', compact('user'));
    }
}