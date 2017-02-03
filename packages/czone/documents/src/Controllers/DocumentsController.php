<?php
namespace Czone\Documents\Controllers;

use App\Http\Controllers\Controller;
use Czone\Documents\Services\DocumentService;

class DocumentsController extends Controller
{
    protected $_documentService=NULL;

    public function __construct(DocumentService $service)
    {
        $this->_documentService=$service;
    }

    public function index()
    {
        $doc_types=json_encode($this->_documentService->getDocumentTypes());
        $saveUrl=route('documents.create');
        return view('contacts::index',compact('doc_types','saveUrl'));
    }
}