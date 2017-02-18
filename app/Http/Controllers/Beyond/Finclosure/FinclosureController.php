<?php

    namespace App\Http\Controllers\Beyond\Finclosure;

    use App\Http\Controllers\Controller;
    use Illuminate\Http\Request;
    use Beyond\Finclosure\Requests\FinclosureRequest;
    use Beyond\Finclosure\Services\FinclosureService;
    use Illuminate\Support\Facades\Auth;

    class FinclosureController extends Controller
    {
        protected $_finclosureService;

        public function __construct(FinclosureService $finclosureService)
        {
            $this->_finclosureService = $finclosureService;
        }

        public function index()
        {
            return view('beyond.finclosure.index');
        }

        public function saveFinclosure(FinclosureRequest $finclosureRequest)
        {
            $selected_account_type = array_keys($finclosureRequest->all())[0];
            // setting type to fill in financial accounts table
            switch($selected_account_type)
            {
                case 'bank_account':
                    $data = (array) $finclosureRequest['bank_account'];
                    $data['type'] = $selected_account_type;
                    $data['user_id'] = Auth::user()->id;
                    $this->_finclosureService->save($data);
                break;

                case 'demat_account':

                break;
            }

            //return response()->json(array('result'=>$selected_account_type));
        }
    }