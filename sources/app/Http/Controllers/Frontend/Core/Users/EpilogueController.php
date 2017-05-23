<?php

namespace App\Http\Controllers\Frontend\Core\Users;

use App\Http\Controllers\FrontendController;
use Beyond\Users\Models\User;
use Beyond\Documents\Services\DocumentService;
use Beyond\Consultants\Services\ConsultantService;
use Beyond\Finclosure\Services\FinclosureService;
use Beyond\Investments\Services\InvestmentService;
use Beyond\Users\Services\UserService;
use Beyond\Users\Services\UserService as BeyondUserService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\App;

class EpilogueController extends FrontendController
{
    protected $_documentService, $_consultantService, $_finclosureService, $_investmentService;

    protected $_userService, $_beyondUserService;

    public function __construct(DocumentService $documentService, ConsultantService $consultantService, FinclosureService $finclosureService, InvestmentService $investmentService, UserService $userService, BeyondUserService $beyondUserService)
    {
        parent::__construct();

        $this->_documentService     =   $documentService;
        $this->_consultantService   =   $consultantService;
        $this->_finclosureService   =   $finclosureService;
        $this->_investmentService   =   $investmentService;
        $this->_userService         =   $userService;
        $this->_beyondUserService   =   $beyondUserService;
    }

    public function index(User $user)
    {
        $documents          =   $this->_documentService->getDocumentsOfUser($user->id);
        $supportedImageTypes=   $this->_documentService->getSupportedMediaTypes();
        $documentTypes      =   $this->_documentService->getDocumentTypes();
        $consultants        =   $this->_consultantService->getBSectionByUserId($user->id);
        $consultantTypes    =   $this->_consultantService->getServiceProviderTypes();
        $financials         =   $this->_finclosureService->getAccountsListByUserId($user->id);
        $financialTypes     =   $this->_finclosureService->getAccountTypes();
        $financial_accounts_with_details =   [];
        foreach ($financialTypes as $key=>$value)
        {
            $financial_accounts_with_details[$key] = $this->_finclosureService->getAccountListOfUserByType($user->id, $key);
        }

        $investmentTypes    =   $this->_investmentService->getInvestmentTypes();
        $investmentsDocType =   $this->_investmentService->getInvestmentsDocType();

        $investments    =   [];
        $investmentsWithRelations   =   [];
        foreach ($investmentTypes as $key=>$value)
        {
            $investments[$key]  =   $this->_investmentService->getInvestmentsByType($user->id, $key);
            $investmentsWithRelations[$key] =   $this->_investmentService->getUserInvestmentsByType($user->id, $key);
        }

        // user profile data

        $user = $this->_userService->getUserById($user->id);
        $beyonduser = $this->_beyondUserService->getExtendedInfoById($user->id);
        $revisitIntervals    =   $this->_beyondUserService->getRevisitIntervals();


        return view('theme.layouts.epilogue', compact('documents', 'documentTypes', 'supportedImageTypes', 'consultants', 'consultantTypes', 'financials', 'financialTypes', 'financial_accounts_with_details', 'investments', 'investmentTypes', 'investmentsDocType', 'investmentsWithRelations', 'user', 'beyonduser', 'revisitIntervals'));



        if(!Storage::exists('/public/epilogue/'.$user->id)) {
            Storage::makeDirectory('/public/epilogue/'.$user->id);
        }

        $path = storage_path('app/public/epilogue'.DIRECTORY_SEPARATOR.$user->id);

        $file = $path . DIRECTORY_SEPARATOR . $user->id .'_epilogue'. '.pdf';

        $pdf = App::make('dompdf.wrapper');
        @$pdf->loadView('theme.layouts.epilogue', compact('documents', 'documentTypes', 'supportedImageTypes', 'consultants', 'consultantTypes', 'financials', 'financialTypes', 'financial_accounts_with_details', 'investments', 'investmentTypes', 'investmentsDocType', 'investmentsWithRelations', 'user', 'beyonduser', 'revisitIntervals'))
            ->setPaper('a4', 'landscape')
            ->save($file)
        ;

        return response()->download($file);
    }
}