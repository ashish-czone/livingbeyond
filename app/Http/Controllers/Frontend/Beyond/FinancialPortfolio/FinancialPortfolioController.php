<?php

    namespace App\Http\Controllers\Frontend\Beyond\FinancialPortfolio;

    use App\Http\Controllers\FrontendController;

    class FinancialPortfolioController extends FrontendController
    {
        protected $_financialProtfolioService;

        public function __construct()
        {
            parent::__construct();
        }

        public function index()
        {
            return view('beyond.financialPortfolio.index');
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