<?php

namespace Czone\Menu\Controllers;

use App\Http\Controllers\Controller;
use Request;
use Validator;
use Response;
use DB;
use Czone\Menu\Models\Menu;
//use Menu;

class MenuController extends Controller
{

    public function index()
    {

        $url = \Route::currentRouteName();
        dd($url);


        // return dd(Menu::getItems());

      //  return 'Welcome to Menu';
    }

}