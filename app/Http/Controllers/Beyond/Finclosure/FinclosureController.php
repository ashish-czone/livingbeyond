<?php

    namespace App\Http\Controllers\Beyond\Finclosure;

    use App\Http\Controllers\Controller;

    class FinclosureController extends Controller
    {
        public function index()
        {
            return view('beyond.finclosure.index');
        }
    }