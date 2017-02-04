<?php
namespace Czone\Documents\Controllers;

use App\Http\Controllers\Controller;
use Czone\Documents\Requests\DocumentRequest;
use Czone\Documents\Services\DocumentService;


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
        $documentRequest->created_by = \Auth::id();
        $documentRequest->updated_by = \Auth::id();
        $this->_documentService->addDocument($documentRequest->all());
        $documents=$this->_documentService->getAllDocuments();

        return response()->json(['success' => 1, 'documents' => $documents]);
    }

    public function edit()
    {}

    public function delete()
    {}

}