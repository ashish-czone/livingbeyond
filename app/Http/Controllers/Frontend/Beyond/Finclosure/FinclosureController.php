<?php

    namespace App\Http\Controllers\Frontend\Beyond\Finclosure;

    use App\Http\Controllers\FrontendController;
    use Illuminate\Http\Request;
    use Beyond\Finclosure\Requests\FinclosureRequest;
    use Beyond\Finclosure\Services\FinclosureService;
    use Illuminate\Support\Facades\Auth;

    class FinclosureController extends FrontendController
    {
        protected $_finclosureService;

        public function __construct(FinclosureService $finclosureService)
        {
            $this->_finclosureService = $finclosureService;
        }

        public function index()
        {
            //$financial_account = $this->_finclosureService->getAccountByUserId(Auth::user()->id);
            return view('beyond.finclosure.index');
        }

        public function editFinclosure(Request $request)
        {
            $data = $request->all();
            $account = $this->_finclosureService->getDetialsByFinancialAccountId($data['financial_account_id']);
            return response()->json(['success' => 1, 'financial_account' => $account]);
        }

        public function saveFinclosure(FinclosureRequest $finclosureRequest)
        {
            $data = (array) $finclosureRequest->all();
            $data['user_id'] = Auth::user()->id;
            $finclosureAccount = $this->_finclosureService->save($data);

            return response()->json(['success' => 1, 'data' => $finclosureAccount]);
        }

        public function list_accounts()
        {
            $financialAccounts = $this->_finclosureService->getAccountsListByUserId(Auth::user()->id);

            return view('beyond.finclosure.list_accounts', compact('financialAccounts'));
        }

        public function updateFinclosure(FinclosureRequest $finclosureRequest)
        {
            $this->_finclosureService->update((array) $finclosureRequest->all());
            $financialAccounts = $this->_finclosureService->getAccountsListByUserId(Auth::user()->id);
            return response()->json(['success' => 1, 'data' => $financialAccounts]);
        }

        public function deleteFinclosure(Request $request)
        {
            $data = $request->all();
            $this->_finclosureService->deleteByFinancialAccountId($data['financial_account_id']);
            return response()->json(['success' => 1]);
        }
    }