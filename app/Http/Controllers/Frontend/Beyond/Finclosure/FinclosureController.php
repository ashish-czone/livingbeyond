<?php

    namespace App\Http\Controllers\Beyond\Finclosure;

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
            parent::__construct();
            $this->_finclosureService = $finclosureService;
        }

        public function index()
        {
            //$financial_account = $this->_finclosureService->getAccountByUserId(Auth::user()->id);
            return view('beyond.finclosure.index');
        }

        public function saveFinclosure(FinclosureRequest $finclosureRequest)
        {
            $data = (array) $finclosureRequest->all();
            $data['user_id'] = Auth::user()->id;
            $this->_finclosureService->save($data);

            //return response()->json(array('result'=>$selected_account_type));
        }

        public function list_accounts()
        {
            return 'hello, this is list accounts';
        }
    }