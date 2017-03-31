<?php
namespace App\Http\Controllers\Frontend\Beyond\Documents;

use App\Http\Controllers\FrontendController;
use Beyond\Documents\Requests\DocumentRequest;
use Beyond\Documents\Requests\DocumentUpdateRequest;
use Beyond\Documents\Services\DocumentService;
use Beyond\Documents\Models\Document;
use Czone\Core\Media\Models\Media;
use Illuminate\Support\Facades\Request;
use Beyond\Documents\Events\DocumentShareEvent;
use Illuminate\Support\Facades\Mail;


class DocumentsController extends FrontendController
{
    protected $_documentService;

    public function __construct(DocumentService $documentService)
    {
        parent::__construct();
        $this->_documentService = $documentService;
    }

    public function index()
    {
        $documentTypes = $this->_documentService->getDocumentTypes();
        $documents = $this->_documentService->getDocumentsOfUser(\Auth::id());
        $mediaTypes = $this->_documentService->getSupportedMediaTypes();
        foreach($documents as $document)
        {
            $document['meta_data'] = json_decode($document['meta_data']);
        }

        return view('beyond.documents.index', compact('documentTypes', 'documents', 'mediaTypes'));
    }

    public function share(Media $media, Request $request)
    {
        //$data   =   Request::all();
        //$attachment = $this->_documentService->addWatermarkToMedia($media->id, $data['watermark']);

        Mail::send('beyond.documents.mail', ['name'=>'testing'], function($message) {
            $data   =   Request::all();
            $attachment = $this->_documentService->addWatermarkToMedia($data['media_id'], $data['watermark']);

            $message->to($data['email'], 'Living Beyond')
                    ->subject('Document Share');
           /* $message->attachData($attachment->encoded, $attachment->basename, [
                'mime' => $attachment->mime,
            ]);*/
           $message->attach($attachment->dirname.DIRECTORY_SEPARATOR.$attachment->basename, [
               'mime' => $attachment->mime,
               'name'   => $attachment->basename
           ]);
            $message->from('info@livingbeyond.in','Living Beyond');
        });

        //event(new DocumentShareEvent($data, [$attachment]));

        return response()->json(['success' => 1]);
    }

    public function store(DocumentRequest $documentRequest)
    {
        $documentData = $documentRequest->all();
        $documentData['owner_id']   = \Auth::id();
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