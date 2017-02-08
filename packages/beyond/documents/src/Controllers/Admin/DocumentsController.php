<?php
    namespace Beyond\Documents\Controllers\Admin;
    use App\Http\Controllers\Controller;
    use Beyond\Documents\Services\DocumentService;
    use Illuminate\Contracts\View\View;

    class DocumentsController extends Controller
    {
        protected $_documentService;

        public function __construct(DocumentService $documentService)
        {
            $this->_documentService = $documentService;
        }

        /*
         * calls Admin/index(view) sends two variables 'documentTypes' which contains types array, and 'documents'
         *  which contains documents array
         *
         * */

        public function index()
        {
            $documentTypes = $this->_documentService->getDocumentTypes();
            $documents = $this->_documentService->getAllDocuments();

            return view('documents::Admin.index', compact('documentTypes','documents'));
        }

        public function store()
        {

        }

        public function edit()
        {

        }

        public function update()
        {

        }

        public function destroy()
        {

        }
    }