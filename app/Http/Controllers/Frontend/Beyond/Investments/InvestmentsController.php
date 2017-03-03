<?php

    namespace App\Http\Controllers\Frontend\Beyond\Investments;

    use App\Http\Controllers\FrontendController;
    use Beyond\Finclosure\Models\DematAccount;
    use Beyond\Investments\Services\InvestmentService;
    use Beyond\Finclosure\Models\BankAccount;
    use Beyond\Investments\Requests\InvestmentRequest;
    use Beyond\Finclosure\Models\Locker;
    use Beyond\Consultants\Models\Consultant;
    use Beyond\Finclosure\Models\MutualFund;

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
            $banks = BankAccount::select('financial_account_id', 'name')->get();
            $lockers = Locker::select('financial_account_id', 'bank_locker_agency')->get();
            $consultants = Consultant::select('consultant_id', 'name')->get();
            $demats = DematAccount::select('financial_account_id', 'depository')->get();
            $mutual_funds = MutualFund::select('financial_account_id', 'organisation_name')->get();
            return view('beyond.investments.index',compact('investmentTypes','banks', 'lockers', 'consultants', 'demats', 'mutual_funds'));
        }

        public function edit(Investment $investment_id)
        {

        }

        public function save(InvestmentRequest $investmentRequest)
        {
            $data = $investmentRequest->all();
            $this->_invetmentService->save($data);
            //return response()->json(array('response' => $data));
        }

        public function update(Investment $investment_id)
        {

        }

        public function destroy(Investment $investment_id)
        {

        }
    }