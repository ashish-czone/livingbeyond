<?php
    namespace App\Http\Controllers\Frontend\Beyond\Finclosure;

    use App\Http\Controllers\FrontendController;
    use Beyond\Finclosure\Models\BSection;
    use Beyond\Finclosure\Services\FinclosureBSectionService;
    use Beyond\Finclosure\Requests\FinclosureBSectionRequest;
    use Illuminate\Support\Facades\Auth;

    class FinclosureBSectionController extends FrontendController
    {
        protected $_bSectionService;
        public function __construct(FinclosureBSectionService $BSectionService)
        {
            parent::__construct();
            $this->_bSectionService = $BSectionService;
        }

        public function index()
        {
            $bSection = $this->_bSectionService->getBSectionByUserId(Auth::user()->id);
            return view('beyond.finclosure.b_section', compact('bSection'));
        }

        public function save(FinclosureBSectionRequest $finclosureBSectionRequest)
        {
            $data = (array) $finclosureBSectionRequest->all();
            $data['user_id']    =   Auth::user()->id;
            $bSection = $this->_bSectionService->save($data);
            return response()->json(['success' => 1, 'data' => $bSection]);
        }

        public function edit(BSection $b_section_id)
        {
            $bSection = $this->_bSectionService->getBSectionById($b_section_id->b_section_id);
            return response()->json(['success' => 1, 'data' => $bSection]);
        }

        public function update(BSection $b_section, FinclosureBSectionRequest $finclosureBSectionRequest)
        {
            $data = (array) $finclosureBSectionRequest->all();
            $bSection = $this->_bSectionService->update($b_section->b_section_id, $data);
            return response()->json(['success' => 1, 'data' => $bSection]);
        }

        public function delete(BSection $b_section)
        {
            $this->_bSectionService->delete($b_section->b_section_id);
            return response()->json(['success' => 1]);
        }

    }