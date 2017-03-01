<?php

    namespace App\Http\Controllers\Frontend\Beyond\Investments;

    use App\Http\Controllers\FrontendController;
    use Beyond\Investments\Services\InvestmentService;

    class InvestmentsController extends FrontendController
    {
        protected $_invetmentService;
        public function __construct(InvestmentService $investmentService)
        {
            parent::__construct();
            $this->_invetmentService = $investmentService;
        }

        public function index()
        {
            $investmentTypes = $this->_invetmentService->getInvestmentTypes();
            return view('beyond.investments.index',compact('investmentTypes'));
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