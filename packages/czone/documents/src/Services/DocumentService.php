<?php
    namespace Czone\Documents\Services;
    use Czone\Documents\Models\Document;
    use Czone\Media\Services\MediaService;
   // use Config;


    class DocumentService
    {
        const TYPE_PAN="PAN";
        const TYPE_ADHAR="ADH";

        protected $_mediaService=NULL;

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
                'created_by'        => $document->created_by  ];
            //$thumbnailConfig = Config::get('users.thumbnails.profile');

            $media=$this->_mediaService->addFile($mediaData);
            return $media;
        }// end of addDocument

        public function getAllDocuments()
        {
            $query = Document::select('document_id','mid.id','mid.file_path','type','title')->join('media as mid','mid.uploadable_id','=','document_id')->orderBy('document_id', 'desc');

            $result = $query->get();

            return $result;
        }
    }