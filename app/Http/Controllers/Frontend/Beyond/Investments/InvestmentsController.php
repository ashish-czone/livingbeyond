<?php

    namespace App\Http\Controllers\Frontend\Beyond\Investments;

    use App\Http\Controllers\FrontendController;
    use Beyond\Investments\Services\InvestmentService;
    use Beyond\Finclosure\Models\BankAccount;
    use Beyond\Investments\Requests\InvestmentRequest;
    use Beyond\Investments\Models\Investment;
    use Beyond\Investments\Models\FixedDeposit;
    use Beyond\Finclosure\Models\Locker;
    use Beyond\Consultants\Models\Consultant;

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
            return view('beyond.investments.index',compact('investmentTypes','banks', 'lockers', 'consultants'));
        }

        public function edit(Investment $investment_id)
        {

        }

        public function save(InvestmentRequest $investmentRequest)
        {
            $data = $investmentRequest->all();
            $investment = new Investment();
            $investment->fill($data);
            $investment->save();
            $data['investment_id'] = $investment->investment_id;

            switch($investment->investment_type)
            {
                case 'fixed_deposit':
                    $fd = new FixedDeposit();
                    $data['fixed_deposit']['investment_id'] = $data['investment_id'];
                    $fd->fill($data['fixed_deposit']);
                    $fd->save();
                    dd($fd);
                break;
            }

            //return response()->json(array('response' => $data));
        }

        public function update(Investment $investment_id)
        {

        }

        public function destroy(Investment $investment_id)
        {

        }
    }