<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 8/3/16
 * Time: 4:19 PM
 */

namespace App\Http\Controllers\Users\Admin;
use App\Http\Controllers\Controller;
use Session;


class DashboardController extends Controller
{


    public function getAction(){
    

   //        dd(\Auth::user());
        $isAdmin = session()->get('is_Admin');
        if ($isAdmin) {
            //dd($isAdmin);
        }
        return view('users.admin.index');
    }

}