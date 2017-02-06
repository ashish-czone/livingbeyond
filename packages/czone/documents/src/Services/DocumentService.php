<?php
    namespace Czone\Documents\Services;
    use Czone\Documents\Models\Document;
    use Czone\Media\Services\MediaService;
    use Illuminate\Support\Facades\DB;

    // use Config;


    class DocumentService
    {
        const TYPE_PAN = "PAN";
        const TYPE_ADHAR = "ADH";

        protected $_mediaService = NULL;

        public function __construct(MediaService $mediaService)
        {
            $this->_mediaService = $mediaService;
        }

        public function getDocumentTypes(){

            return [
                self::TYPE_PAN => 'Pan',
                self::TYPE_ADHAR => 'Adhar'
            ];
        }

        public function addDocument(array $data)
        {
            $document = Document::create($data);

            $mediaData = [
                'uploadable_id'     => $document->document_id,
                'uploadable_type'   => Document::class,
                'collection'        => $document->type,
                'created_by'        => $document->created_by,
                'file'              => $data['file']
            ];
            //$thumbnailConfig = Config::get('users.thumbnails.profile');

            $media = $this->_mediaService->addFile($mediaData);
            return $media;
        }// end of addDocument

        public function getAllDocuments()
        {
            $query = Document::select('document_id','mid.id as media_id','mid.file_path','type','title')->join('media as mid','mid.uploadable_id','=','document_id')->orderBy('document_id', 'desc');

            $result = $query->get();

            return $result;

        }

        public function getDocumentById(int $document_id = 0)
        {
            //return Document::findOrFail($id);

            $query = Document::select('document_id','mid.id as media_id','mid.file_path','type','title')->join('media as mid','mid.uploadable_id','=','document_id')->where('document_id', '=', $document_id);

            $result = $query->first();

            return $result;

        }

        public function updateDocument(int $document_id = 0,array $updates)
        {

            $result = Document::where('document_id', $document_id)
                ->update(['type' => $updates['type'],'title'=>$updates['title'],'updated_by'=>$updates['updated_by']]);

            if(!empty($updates['file'])){
                $result=$this->_mediaService->addFile(['uploadable_id'=>$document_id,'uploadable_type'=>Document::class,'collection'=>$updates['type'],'file'=>$updates['file']]);
            }

            return $result;

        }

        public function deleteDocument(int $document_id)
        {
            $document = $this->getDocumentById($document_id);

            $result = $this->_mediaService->deleteImage(['uploadable_id'=>$document_id,'uploadable_type'=>Document::class,'collection'=>$document->type]);
            $result = Document::where("document_id",$document_id)->delete();


            return $result;

            // DELETE THE FILE AS WELL ON PATH
        }
    }