<?php
namespace App\Http\Controllers\Frontend\Beyond\Consultants;

use App\Http\Controllers\FrontendController;
use Beyond\Consultants\Models\Consultant;
use Beyond\Consultants\Services\ConsultantService;
use Beyond\Consultants\Requests\ConsultantRequest;
use Illuminate\Support\Facades\Auth;

class ConsultantsController extends FrontendController
{
    protected $_consultantService;

    public function __construct(ConsultantService $consultantService)
    {
        parent::__construct();
        $this->_consultantService = $consultantService;
    }

    public function index()
    {
        $bSection = $this->_consultantService->getBSectionByUserId(Auth::user()->id);
        $serviceProviderTypes   =   $this->_consultantService->getServiceProviderTypes();
        return view('beyond.consultants.index', compact('bSection', 'serviceProviderTypes'));
    }

    public function fetch()
    {
        $bSection = $this->_consultantService->getBSectionByUserIdWithPagination(Auth::user()->id);
        return response()->json($bSection);
    }

    public function save(ConsultantRequest $consultantRequest)
    {
        $data = (array) $consultantRequest->all();
        $data['user_id']    =   Auth::user()->id;
        $bSection = $this->_consultantService->save($data);
        return response()->json(['success' => 1, 'data' => $bSection]);
    }

    public function edit(Consultant $consultant)
    {
        $bSection = $this->_consultantService->getBSectionById($consultant->consultant_id);
        return response()->json(['success' => 2, 'data' => $bSection]);
    }

    public function update(Consultant $consultant, ConsultantRequest $consultantRequest)
    {
        $data = (array) $consultantRequest->all();
        $bSection = $this->_consultantService->update($consultant->consultant_id, $data);
        return response()->json(['success' => 1, 'data' => $bSection]);
    }

    public function delete(Consultant $consultant)
    {
        $this->_consultantService->delete($consultant->consultant_id);
        return response()->json(['success' => 1]);
    }

}