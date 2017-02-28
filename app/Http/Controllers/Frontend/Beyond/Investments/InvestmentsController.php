<?php

    namespace App\Http\Controllers\Frontend\Beyond\Investments;

    use App\Http\Controllers\FrontendController;

    class InvestmentsController extends FrontendController
    {
        public function __construct()
        {
            parent::__construct();
        }

        public function index()
        {
            return view('beyond.investments.index');
        }

        public function edit()
        {

        }

        public function save()
        {

        }

        public function destroy()
        {

        }
    }