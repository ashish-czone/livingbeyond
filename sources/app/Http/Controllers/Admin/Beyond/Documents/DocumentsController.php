<?php
    namespace App\Http\Controllers\Admin\Beyond\Documents;

    use App\Http\Controllers\AdminController;
    use Beyond\Documents\Models\Document;
    use Beyond\Documents\Services\DocumentService;
    use Beyond\Documents\Requests\Admin\DocumentRequest;
    use Beyond\Documents\Requests\Admin\DocumentUpdateRequest;


    class DocumentsController extends AdminController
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
            $documents = $this->_documentService->getDocuments();
            $users = $this->_documentService->getAllCustomers();
            $mediaTypes = $this->_documentService->getSupportedMediaTypes();

            return view('beyond.documents.index', compact('documentTypes','documents','users', 'mediaTypes'));
        }

        public function store(DocumentRequest $documentRequest)
        {
            $documentData = $documentRequest->all();
            $documentData['owner_id']   = isset($documentData['user']) ? $documentData['user'] : \Auth::id();
            $documentData['created_by'] = \Auth::id();
            $documentData['updated_by'] = \Auth::id();
            $document=$this->_documentService->addDocument($documentData);
            $document['meta_data'] = json_decode($document['meta_data']);
            // image meta data string to json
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
            $document['meta_data'] = json_decode($document['meta_data']);
            // image meta data string to json

            return response()->json(['success' => 1, 'document' => $document]);
        }

        public function destroy(Document $document)
        {
            $this->_documentService->deleteDocument($document->document_id);

            return response()->json(['success' => 1]);
        }
    }