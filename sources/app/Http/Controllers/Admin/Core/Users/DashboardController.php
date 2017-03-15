<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 8/3/16
 * Time: 4:19 PM
 */

namespace App\Http\Controllers\Admin\Core\Users;
use App\Http\Controllers\AdminController;
use Session;


class DashboardController extends AdminController
{


    public function getAction(){
    

   //        dd(\Auth::user());
        $isAdmin = session()->get('is_Admin');
        if ($isAdmin) {
            //dd($isAdmin);
        }
        return view('core.users.index');
    }

}