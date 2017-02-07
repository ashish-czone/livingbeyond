<?php
    namespace Beyond\Documents\Services;
    use Beyond\Documents\Models\Document;
    use Czone\Media\Services\MediaService;
    use Config;

    class DocumentService
    {
        const TYPE_PAN = "PAN";
        const TYPE_ADHAR = "ADH";

        protected $_mediaService;

        public function __construct(MediaService $mediaService)
        {
            $this->_mediaService = $mediaService;
        }

        public function getDocumentTypes(){

            return [
                self::TYPE_PAN      => 'Pan',
                self::TYPE_ADHAR    => 'Adhar'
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
            $thumbnailConfig = Config::get('users.thumbnails.profile');

            $this->_mediaService->addMedia($mediaData,$thumbnailConfig);
            $document = $this->getDocumentById($document->document_id);
            return $document;
        }// end of addDocument

        public function getAllDocuments()
        {
            $query = Document::select('document_id','mid.id as media_id','mid.file_path','type','title')
                ->join('media as mid','mid.uploadable_id','=','document_id')
                ->orderBy('document_id', 'desc');

            $result = $query->get();

            return $result;

        }

        public function getDocumentById($document_id)
        {

            $query = Document::select('document_id','mid.id as media_id','mid.file_path','type','title')
                ->join('media as mid','mid.uploadable_id','=','document_id')
                ->where('document_id', '=', $document_id);

            $result = $query->first();

            return $result;

        }

        public function updateDocument($document_id, array $updates)
        {

            $document=Document::where('document_id', $document_id)
                ->update([
                    'type'          => $updates['type'],
                    'title'         => $updates['title'],
                    'updated_by'    => $updates['updated_by']
                ]);

            $result = $this->getDocumentById($document_id);
            // just for sending media id for update

            $thumbnailConfig = Config::get('users.thumbnails.profile');

            if(!empty($updates['file'])){
                $this->_mediaService->editMedia(
                    $result->media_id,
                    [
                    'uploadable_id'     => $document_id,
                    'uploadable_type'   => Document::class,
                    'collection'        => $updates['type'],
                    'file'              => $updates['file']
                    ],
                    $thumbnailConfig
                );
            }

            $result = $this->getDocumentById($document_id);
            // received all updates

            return $result;

        }

        public function deleteDocument($document_id)
        {
            $document = $this->getDocumentById($document_id);

            $this->_mediaService->deleteMedia($document->media_id);

            Document::where("document_id", $document_id)->delete();
        }
    }