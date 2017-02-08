<?php
    namespace Beyond\Documents\Controllers\Admin;
    use App\Http\Controllers\Controller;
    use Beyond\Documents\Models\Document;
    use Beyond\Documents\Services\DocumentService;
    use Beyond\Documents\Requests\Admin\DocumentRequest;
    use Beyond\Documents\Requests\Admin\DocumentUpdateRequest;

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
            $users = $this->_documentService->getAllUsers();

            return view('documents::Admin.index', compact('documentTypes','documents','users'));
        }

        public function store(DocumentRequest $documentRequest)
        {
            $documentData = $documentRequest->all();
            $documentData['created_by'] = $documentData['user'];
            $documentData['updated_by'] = \Auth::id();
            $document=$this->_documentService->addDocument($documentData);

            return response()->json(['success' => 1, 'document' => $document]);
        }

        public function edit(Document $document)
        {
            $document = $this->_documentService->getDocumentById($document->document_id);

            return response()->json(['success' => 1, 'document' => $document]);
        }

        public function update(Document $document, DocumentUpdateRequest $request)
        {
            $updates = $request->all();
            $updates['updated_by'] = \Auth::id();
            $document = $this->_documentService->updateDocument($document->document_id, $updates);

            return response()->json(['success' => 1, 'document' => $document]);
        }

        public function destroy(Document $document)
        {
            $this->_documentService->deleteDocument($document->document_id);

            return response()->json(['success' => 1]);
        }
    }