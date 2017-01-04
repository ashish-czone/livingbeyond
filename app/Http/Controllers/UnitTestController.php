<?php

namespace App\Http\Controllers;


class UnitTestController extends Controller
{

    public function showVue()
    {
        return view('unit_tests.show_vue');
    }

}
