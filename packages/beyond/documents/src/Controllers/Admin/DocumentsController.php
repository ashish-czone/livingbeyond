<?php
    namespace Beyond\Documents\Controllers\Admin;
    use App\Http\Controllers\Controller;
    use Beyond\Documents\Models\Document;
    use Beyond\Documents\Services\DocumentService;
    use Beyond\Documents\Requests\Admin\DocumentRequest;
    use Beyond\Documents\Requests\Admin\DocumentUpdateRequest;
    use Illuminate\Session\Middleware\AuthenticateSession;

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

            return view('documents::admin.index', compact('documentTypes','documents','users'));
        }

        public function store(DocumentRequest $documentRequest)
        {
            $documentData = $documentRequest->all();
            $documentData['owner_id']   = isset($documentData['user']) ? $documentData['user'] : \Auth::id();
            $documentData['created_by'] = \Auth::id();
            $documentData['updated_by'] = \Auth::id();
            $document=$this->_documentService->addDocument($documentData);

            return response()->json(['success' => 1, 'document' => $document]);
        }

        public function edit(Document $document)
        {
            $document = $this->_documentService->getDocumentById($document->document_id);

            return response()->json(['success' => 1, 'document' => $document]);
        }

        public function update(Document $document, DocumentUpdateRequest $documentUpdateRequest)
        {
            $updates = $documentUpdateRequest->all();

            $aboutToUpdate=[
                'type'          => $updates['type'],
                'title'         => $updates['title']
            ];

            if(isset($updates['file']))
            {
                $aboutToUpdate['file']=$updates['file'];
            }

            if(isset($updates['user']))
            {
                // only for admin case
                $aboutToUpdate['owner_id'] = $updates['user'];
            }
            $aboutToUpdate['updated_by'] = \Auth::id();

            $document = $this->_documentService->updateDocument($document->document_id,  $aboutToUpdate);

            return response()->json(['success' => 1, 'document' => $document]);
        }

        public function destroy(Document $document)
        {
            $this->_documentService->deleteDocument($document->document_id);

            return response()->json(['success' => 1]);
        }
    }