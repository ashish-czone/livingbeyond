<?php
namespace App\Http\Controllers\Frontend\Beyond\Documents;

use App\Http\Controllers\FrontendController;
use Beyond\Documents\Requests\DocumentRequest;
use Beyond\Documents\Requests\DocumentUpdateRequest;
use Beyond\Documents\Requests\ShareRequest;
use Beyond\Documents\Requests\DownloadRequest;
use Beyond\Documents\Services\DocumentService;
use Beyond\Documents\Models\Document;
use Beyond\Investments\Services\InvestmentService;
use Czone\Core\Media\Models\Media;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Mail;
use PhpParser\Comment\Doc;
use Swift_SmtpTransport;
use Swift_Mailer;
use Cookie;


class DocumentsController extends FrontendController
{
    protected $_documentService;
    protected $_investmentService;

    public function __construct(DocumentService $documentService, InvestmentService $investmentService)
    {
        parent::__construct();
        $this->_documentService = $documentService;
        $this->_investmentService   =   $investmentService;
    }

    public function index()
    {

        $documentTypes = $this->_documentService->getDocumentTypes();

        $mediaTypes = $this->_documentService->getSupportedMediaTypes();

        $investmentsDocType =   $this->_investmentService->getInvestmentsDocType();


        return view('beyond.documents.index', compact('documentTypes', 'documents', 'mediaTypes', 'investmentsDocType'));
    }

    public function fetch(){
        $docsPagination = $this->_documentService->getDocumentsOfUserWithPagination(\Auth::id());

        return response()->json($docsPagination);
    }


    public function share(Document $document, ShareRequest $request)
    {
        // Backup your default mailer
        $backup = Mail::getSwiftMailer();
        // Setup your gmail mailer
        $transport = Swift_SmtpTransport::newInstance(config("document_config.MAIL_HOST"), config("document_config.MAIL_PORT"), config("document_config.MAIL_ENCRYPTION"));
        $transport->setUsername(config("document_config.MAIL_USERNAME"));
        $transport->setPassword(config("document_config.MAIL_PASSWORD"));
        // Any other mailer configuration stuff needed...

        $gmail = new Swift_Mailer($transport);

        // Set the mailer as gmail
        Mail::setSwiftMailer($gmail);

        try{
            Mail::send('beyond.documents.email', ['user_name'   => \Auth::user()->name ], function($message) {
                $data   =   Request::all();
                $attachment = $this->_documentService->addWatermarkToMedia($data['media_id'], $data['watermark']);

                $message->to($data['email'], Null)
                    ->subject('LIVING BEYOND – '.\Auth::user()->name.' SHARED A FILE');
                $message->attach($attachment->dirname.DIRECTORY_SEPARATOR.$attachment->basename, [
                    'mime' => $attachment->mime,
                    'name'   => $attachment->basename
                ]);
            });
        }
        catch (\Exception $exception){
            // Restore your original mailer
            Mail::setSwiftMailer($backup);
            return response()->json(['success' => 0, 'message'  =>  ['Could not process this file.',$exception->getMessage()]]);
        }
        // Restore your original mailer
        Mail::setSwiftMailer($backup);


        return response()->json(['success' => 1]);
    }

    public function download_old(Document $document, DownloadRequest $request)
    {
        try{
                $media  =   Media::where('uploadable_id', '=', $document->document_id)
                        ->where('uploadable_type', '=', Document::class)
                        ->first();
            if($request->input('path')){
                //return response()->download($request->input('path'));
                return response()->download(storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$request->input('path')));
            }else{
                $watermark = $request->input('watermark');
                $attachment = $this->_documentService->addWatermarkToMedia($media->id, $watermark);
                $attachment->encoded='';
                return response()->json(['success' => 1,'attachment' => $attachment->dir.DIRECTORY_SEPARATOR.$attachment->basename]);
            }
        }catch (\Exception $exception){
            return response()->json(['success' => 0, 'message'  =>  ['Could not process this file.',$exception->getMessage()]]);
        }
    }

    public function download(Document $document, DownloadRequest $request)
    {
        try{
            $media  =   Media::where('uploadable_id', '=', $document->document_id)
                ->where('uploadable_type', '=', Document::class)
                ->first();
                $watermark = $request->input('watermark');
                $attachment = $this->_documentService->addWatermarkToMedia($media->id, $watermark);
                $attachment->encoded='';
                //return response()->json(['success' => 1,'attachment' => $attachment->dir.DIRECTORY_SEPARATOR.$attachment->basename]);
                Cookie::queue(Cookie::make('downloadStarted', 1, 1));
                return response()->download(storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$attachment->dir.DIRECTORY_SEPARATOR.$attachment->basename));

        }catch (\Exception $exception){
            return response()->json(['success' => 0, 'message'  =>  ['Could not process this file.',$exception->getMessage()]]);
        }
    }

    public function downloadFile(){

    }

    public function store(DocumentRequest $documentRequest)
    {
        $documentData = $documentRequest->all();
        $documentData['owner_id']   = \Auth::id();
        $documentData['created_by'] = \Auth::id();
        $documentData['updated_by'] = \Auth::id();
        $document=$this->_documentService->addDocument($documentData);
        if($document)
        {
            $document['meta_data'] = json_decode($document['meta_data']);
            // image meta data string to json
            return response()->json(['success' => 1, 'document' => $document]);
        }
        return response()->json(['message' => 'File is too large please check your storage space or contact admin !']);
    }

    public function edit(Document $document)
    {
        $document = $this->_documentService->getDocumentById($document->document_id);
        if($document)
        {
            $document['meta_data'] = json_decode($document['meta_data']);
            return response()->json(['success' => 2, 'document' => $document]);
        }

        return response()->json(['message' => 'Storage space exceed please check your subscription or contact admin !']);
    }

    public function update(Document $document, DocumentUpdateRequest $documentUpdateRequest)
    {

        $updates = $documentUpdateRequest->all();
        $updates['updated_by'] = \Auth::id();
        $document = $this->_documentService->updateDocument($document->document_id, $updates);
        $document['meta_data'] = json_decode($document['meta_data']);
        // image meta data string to json
        return response()->json(['success' => 1, 'document' => $document]);
    }

    public function delete(Document $document)
    {
        $this->_documentService->deleteDocument($document->document_id);

        return response()->json(['success' => 1]);
    }
}