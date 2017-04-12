<?php

    namespace App\Http\Controllers\Frontend\Beyond\Finclosure;

    use App\Http\Controllers\FrontendController;
    use Beyond\Finclosure\Models\FinancialAccount;
    use Beyond\Finclosure\Requests\FinclosureRequest;
    use Beyond\Finclosure\Services\FinclosureService;

    use Illuminate\Support\Facades\Auth;

    class FinclosureController extends FrontendController
    {
        protected $_finclosureService;

        public function __construct(FinclosureService $finclosureService)
        {
            parent::__construct();
            $this->_finclosureService = $finclosureService;

        }

        public function index()
        {
            $financialAccounts = $this->_finclosureService->getAccountsListByUserId(Auth::user()->id);
            $accountTypes = $this->_finclosureService->getAccountTypes();

            return view('beyond.finclosure.index', compact('financialAccounts','accountTypes'));
        }

        public function fetch()
        {
            $financialAccounts = $this->_finclosureService->getAccountsListByUserIdWithPagination(Auth::user()->id);

            return response()->json($financialAccounts);
        }

        public function editFinclosure(FinancialAccount $financialAccount)
        {
            $account = $this->_finclosureService->getDetialsByFinancialAccountId($financialAccount->financial_account_id);
            return response()->json(['success' => 2, 'data' => $account]);
        }

        public function saveFinclosure(FinclosureRequest $finclosureRequest)
        {
            $data = (array) $finclosureRequest->all();
            $data['user_id'] = Auth::user()->id;
            $financialAccount = $this->_finclosureService->save($data);

            return response()->json(['success' => 1, 'data' => $financialAccount]);
        }


        public function updateFinclosure(FinancialAccount $financialAccount, FinclosureRequest $finclosureRequest)
        {
            $financialAccount = $this->_finclosureService->update($financialAccount->financial_account_id, (array) $finclosureRequest->all());

            return response()->json(['success' => 1, 'data' => $financialAccount]);
        }

        public function deleteFinclosure(FinancialAccount $financialAccount)
        {
            $this->_finclosureService->deleteByFinancialAccountId($financialAccount->financial_account_id);
            return response()->json(['success' => 1]);
        }
    }