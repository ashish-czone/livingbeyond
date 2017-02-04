<?php
namespace Czone\Documents\Controllers;

use App\Http\Controllers\Controller;
use Czone\Documents\Services\DocumentService;
use Czone\Documents\Requests\DocumentsRequests;
use Request;


class DocumentsController extends Controller
{
    protected $_documentService=NULL;

    public function __construct(DocumentService $service)
    {
        $this->_documentService=$service;
    }

    public function index()
    {
        $doc_types = json_encode($this->_documentService->getDocumentTypes());
        $saveUrl = route('documents.store');
        $documents=$this->_documentService->getAllDocuments();
        return view('contacts::index',compact('doc_types','saveUrl','documents'));
    }

    public function store(DocumentsRequests $req)
    {
        $request = Request::all();
        $request['created_by'] = \Auth::id();
        $request['updated_by'] = \Auth::id();
        $this->_documentService->addDocument($request);
        $docs=$this->_documentService->getAllDocuments();

        return response()->json(['success' => 1, 'documents' => $docs]);
    }

}