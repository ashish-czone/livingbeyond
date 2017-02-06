<?php
namespace Czone\Documents\Controllers;

use App\Http\Controllers\Controller;
use Czone\Documents\Requests\DocumentRequest;
use Czone\Documents\Services\DocumentService;
use Czone\Documents\Models\Document;
use Request;


class DocumentsController extends Controller
{
    protected $_documentService;

    public function __construct(DocumentService $documentService)
    {
        $this->_documentService = $documentService;
    }

    public function index()
    {
        $documentTypes = ($this->_documentService->getDocumentTypes());
        $documents=$this->_documentService->getAllDocuments();
        return view('documents::index',compact('documentTypes','documents'));
    }

    public function store(DocumentRequest $documentRequest)
    {
        $document=$documentRequest->all();
        $document['created_by'] = \Auth::id();
        $document['updated_by'] = \Auth::id();
        $this->_documentService->addDocument($document);
        $documents = $this->_documentService->getAllDocuments();

        return response()->json(['success' => 1, 'documents' => $documents]);
    }

    public function edit(Document $document)
    {
        $document = $this->_documentService->getDocumentById($document->document_id);
        return response()->json(['success' => 1, 'document' => $document]);
    }

    public function update(Document $document)
    {
        $updates = Request::all();
        $updates['updated_by'] = \Auth::id();
        $response = $this->_documentService->updateDocument($document->document_id,$updates);
        $documents = $this->_documentService->getAllDocuments();
        return response()->json(['success' => 1, 'documents' => $documents]);
    }

    public function delete(Document $document)
    {
        $this->_documentService->deleteDocument($document->document_id);
        $documents = $this->_documentService->getAllDocuments();
        return response()->json(['success' => 1, 'documents' => $documents]);
    }


}