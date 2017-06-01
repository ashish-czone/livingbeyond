<?php

    namespace App\Http\Controllers\Frontend\Beyond\Investments;

    use App\Http\Controllers\FrontendController;
    use Beyond\Documents\Services\DocumentService;
    use Beyond\Finclosure\Models\DematAccount;
    use Beyond\Investments\Models\Mode;
    use Beyond\Investments\Services\InvestmentService;
    use Beyond\Finclosure\Models\BankAccount;
    use Beyond\Investments\Requests\InvestmentRequest;
    use Beyond\Finclosure\Models\Locker;
    use Beyond\Consultants\Models\Consultant;
    use Beyond\Finclosure\Models\MutualFund;
    use Beyond\Investments\Models\Investment;
    use Beyond\Finclosure\Models\FinancialAccount;


    class InvestmentsController extends FrontendController
    {
        protected $_invetmentService;
        protected $_documentService;
        public function __construct(InvestmentService $investmentService, DocumentService $documentService)
        {
            parent::__construct();
            $this->_invetmentService = $investmentService;
            $this->_documentService =   $documentService;
        }

        public function loadInvestmentsByType(string $investment_type)
        {
            $response = $this->_invetmentService->getInvestmentsByTypeWithPagination(\Auth::id(), $investment_type);
            return response()->json($response);
        }

        public function index()
        {
            $investmentTypes = $this->_invetmentService->getInvestmentTypes();

            $banks = BankAccount::select('bank_accounts.financial_account_id', 'name' , 'financial_accounts.account_number')->join('financial_accounts', 'financial_accounts.financial_account_id', '=', 'bank_accounts.financial_account_id')->where('financial_accounts.user_id', \Auth::id())->get();

            $lockers = Locker::select('lockers.financial_account_id', 'bank_locker_agency' , 'financial_accounts.account_number')->join('financial_accounts', 'financial_accounts.financial_account_id', '=', 'lockers.financial_account_id')->where('financial_accounts.user_id', \Auth::id())->get();

            $consultants = Consultant::select('consultant_id', 'name')->where('consultants.user_id', \Auth::id())->get();

            $demats = DematAccount::select('demat_accounts.financial_account_id', 'financial_accounts.account_number', 'depository_participant')->join('financial_accounts', 'financial_accounts.financial_account_id', '=', 'demat_accounts.financial_account_id')->where('financial_accounts.user_id', \Auth::id())->get();

            $mutual_funds = MutualFund::select('mutual_funds.financial_account_id', 'organisation_name' , 'financial_accounts.account_number')->join('financial_accounts', 'financial_accounts.financial_account_id', '=', 'mutual_funds.financial_account_id')->where('financial_accounts.user_id', \Auth::id())->get();

            $mediaTypes = $this->_documentService->getSupportedMediaTypes();

            return view('beyond.investments.index',compact('investmentTypes','banks', 'lockers', 'consultants', 'demats', 'mutual_funds', 'mediaTypes'));
        }


        public function edit(Investment $investment_id)
        {
            $result = $this->_invetmentService->getInvestmentById(\Auth::id(), $investment_id->investment_id);
            return response()->json(['success' => 2, 'data' => $result]);
        }

        public function save(InvestmentRequest $investmentRequest)
        {
            $data = $investmentRequest->all();
            $data['user_id']    =  \Auth::id();
            $data['owner_id']   = \Auth::id();
            $data['created_by'] = \Auth::id();
            $data['updated_by'] = \Auth::id();
            $data['epilogue'] = 'yes';
            $data = $this->_invetmentService->save($data);

            return $data?response()->json(['success' => 1, 'data' => $data]) : response()->json(['success' => 2, 'data' => $data]);
        }

        public function update(Investment $investment_id, InvestmentRequest $investmentRequest)
        {
            $data = $investmentRequest->all();
            $data['owner_id']   = \Auth::id();
            $data['created_by'] = \Auth::id();
            $data['updated_by'] = \Auth::id();
            $data['epilogue'] = 'yes';
            $result = $this->_invetmentService->update($investment_id->investment_id, $data);
            return $result?response()->json(['success' => 1, 'data' => $result]):response()->json(['success' => 2, 'data' => $result]);
        }

        public function destroy(Investment $investment_id)
        {
            $this->_invetmentService->delete($investment_id->investment_id);
            return response()->json(['success' => 1]);
        }
    }