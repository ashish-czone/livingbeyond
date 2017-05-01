<?php

namespace App\Http\Controllers\Frontend\Core\Users;

use App\Http\Controllers\FrontendController;
use Beyond\Users\Models\User;
use Beyond\Documents\Services\DocumentService;
use Beyond\Consultants\Services\ConsultantService;
use Beyond\Finclosure\Services\FinclosureService;
use Beyond\Investments\Services\InvestmentService;

class EpilogueController extends FrontendController
{
    protected $_documentService, $_consultantService, $_finclosureService, $_investmentService;
    public function __construct(DocumentService $documentService, ConsultantService $consultantService, FinclosureService $finclosureService, InvestmentService $investmentService)
    {
        parent::__construct();

        $this->_documentService     =   $documentService;
        $this->_consultantService   =   $consultantService;
        $this->_finclosureService   =   $finclosureService;
        $this->_investmentService   =   $investmentService;
    }

    public function index(User $user)
    {
        //dd($user);
        $documents  =   $this->_documentService->getDocumentsOfUser($user->id);
        $consultants =   $this->_consultantService->getBSectionByUserId($user->id);
        $financials  =   $this->_finclosureService->getAccountsListByUserId($user->id);
        $investmentTypes =   $this->_investmentService->getInvestmentTypes();

        $investments    =   [];
        foreach ($investmentTypes as $key=>$value)
        {
            $investments[$key]  =   $this->_investmentService->getInvestmentsByType($user->id, $key);
        }

        return view('theme.layouts.epilogue', compact('documents', 'consultants', 'financials', 'investments', 'investmentTypes'));
    }
}