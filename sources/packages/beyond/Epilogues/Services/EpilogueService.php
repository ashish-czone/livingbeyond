<?php

namespace Beyond\Epilogues\Services;

use Beyond\Users\Models\User;
use Beyond\Documents\Services\DocumentService;
use Beyond\Consultants\Services\ConsultantService;
use Beyond\Finclosure\Services\FinclosureService;
use Beyond\Investments\Services\InvestmentService;
use Beyond\Users\Services\UserService;
use Beyond\Users\Services\UserService as BeyondUserService;
use Chumper\Zipper\Zipper;
use Dompdf\Exception;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\App;
use Beyond\Epilogues\Models\Epilogue;
use Illuminate\Support\Facades\View;
use Symfony\Component\Debug\Exception\FatalThrowableError;
use Beyond\Epilogues\Helpers\PdfHelper;
use PDF;

class EpilogueService{

    protected $_documentService,$_consultantService, $_finclosureService, $_investmentService, $_userService, $_beyondUserService;

    public function __construct(DocumentService $documentService, ConsultantService $consultantService, FinclosureService $finclosureService, InvestmentService $investmentService, UserService $userService, BeyondUserService $beyondUserService)
    {
        $this->_documentService     =   $documentService;
        $this->_consultantService   =   $consultantService;
        $this->_finclosureService   =   $finclosureService;
        $this->_investmentService   =   $investmentService;
        $this->_userService         =   $userService;
        $this->_beyondUserService   =   $beyondUserService;
    }



    public function generateEpilogueOfUser(int $userId, $format=NULL)
    {
        $user   = User::findOrFail($userId);

        $documents          =   $this->_documentService->getDocumentsOfUser($user->id,['epilogue'=>'yes']);
        $supportedImageTypes=   $this->_documentService->getSupportedMediaTypes();
        $documentTypes      =   $this->_documentService->getDocumentTypes();
        $consultants        =   $this->_consultantService->getBSectionByUserId($user->id);
        $consultantTypes    =   $this->_consultantService->getServiceProviderTypes();
        $financials         =   $this->_finclosureService->getAccountsListByUserId($user->id);

        $financialTypes     =   $this->_finclosureService->getAccountTypes();
        $financial_accounts_with_details =   [];
        foreach ($financialTypes as $key=>$value)
        {
            //$financial_accounts_with_details[$key] = $this->_finclosureService->getAccountListOfUserByType($user->id, $key);
            $financial_accounts_with_details[$key] = $this->_finclosureService->getUserFinancialAccountsWithRelations($user->id, $key);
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

        $user = $this->_userService->getUserById((int)$user->id);

        $beyonduser = $this->_beyondUserService->getExtendedInfoById((int)$user->id);
        $revisitIntervals    =   $this->_beyondUserService->getRevisitIntervals();

        if($format=='HTML')
        {
            return view('beyond.epilogues.epilogue', compact('documents', 'documentTypes', 'supportedImageTypes', 'consultants', 'consultantTypes', 'financials', 'financialTypes', 'financial_accounts_with_details', 'investments', 'investmentTypes', 'investmentsDocType', 'investmentsWithRelations', 'user', 'beyonduser', 'revisitIntervals'));
        }


        if(!Storage::exists('/public/epilogue/'.$user->id)) {
            Storage::makeDirectory('/public/epilogue/'.$user->id);
        }

        $path = storage_path('app/public/epilogue'.DIRECTORY_SEPARATOR.$user->id);

        $file = $path . DIRECTORY_SEPARATOR . str_replace("/", '-', $user->name) .'_epilogue'. '.pdf';


        PDF::reset();
        PDF::SetTitle('Epilogue');
        PDF::setFontSubsetting(false);
        PDF::setFooterCallback(function ($pdf){
            // Position at 15 mm from bottom
            $pdf->SetY(-15);
            // Set font
            $pdf->SetFont('helvetica', 'I', 8);
            // Page number
            $pdf->Cell(0, 10, 'Page '.$pdf->getAliasNumPage().'/'.$pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        $html = View::make('beyond.epilogues.the_epilogue_cover')->render();
        PDF::AddPage();
        PDF::writeHTML($html, true, false, true, false, '');

        $html = View::make('beyond.epilogues.epilogue', compact('documents', 'documentTypes', 'supportedImageTypes', 'consultants', 'consultantTypes', 'financials', 'financialTypes', 'financial_accounts_with_details', 'investments', 'investmentTypes', 'investmentsDocType', 'investmentsWithRelations', 'user', 'beyonduser', 'revisitIntervals'))->render();

        PDF::AddPage();
        PDF::writeHTML($html, true, false, true, false, '');


        PDF::Output($file, 'F');



        //-----zip
        $zip    =   new Zipper();
        $epilogue_title =   str_replace("/", '-', $user->name).'_Epilogue.zip';
        //echo 'Starting to create zip...'.$epilogue_title.' Time:'.date('H:i:s');
        $zip->make($path.DIRECTORY_SEPARATOR.$epilogue_title)->add($file);

        foreach ($documents as $doc)
        {
            $zip->add(storage_path('app/public/'.$doc->file_path));
        }

        $zip->close();

        unlink($file);

        //echo 'Zip created...'.$epilogue_title.' Time:'.date('H:i:s');

        $epilogue   =   Epilogue::where('user_id', '=', $user->id)
                                ->orderBy('updated_at','desc')
                                ->first();

        if($epilogue)
        {
            if($epilogue->path && $epilogue->code)
            {
                $epilogue->processed    =   1;
                $epilogue->save();
                return $epilogue;
            }
        }

        $code   =   $this->_userService->getVerificationCode(['email'=>$user->email]);

        $epilogue
            ->fill(['code'=>$code, 'filename'=>$epilogue_title, 'path'=>$path, 'extension'=>'zip', 'processed'=>1])
            ->save();

        return $epilogue;
    }

}

