<?php
namespace Czone\Documents\Controllers;

use App\Http\Controllers\Controller;
use Czone\Documents\Services\DocumentService;
use Czone\Clients\Requests\DocumentsRequests;
use Request;

class DocumentsController extends Controller
{
    protected $_documentService=NULL;
    public $result=array('data'=>array(),'result'=>0);

    public function __construct(DocumentService $service)
    {
        $this->_documentService=$service;
    }

    public function index()
    {
        $doc_types=json_encode($this->_documentService->getDocumentTypes());
        $saveUrl=route('documents.store');
        return view('contacts::index',compact('doc_types','saveUrl'));
    }

    public function store(DocumentsRequests $request)
    {
        $request = Request::all();
        if(!empty($request))
        {
            $this->_documentService->addDocument($request);
        }

        //$this->result=array('data'=>array('req'=>$req),'result'=>1);
        //return response()->json($this->result);
    }
}