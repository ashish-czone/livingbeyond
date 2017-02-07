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

            $this->_mediaService->addFile($mediaData,$thumbnailConfig);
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

            Document::where('document_id', $document_id)
                ->update([
                    'type'          => $updates['type'],
                    'title'         => $updates['title'],
                    'updated_by'    => $updates['updated_by']
                ]);

            if(!empty($updates['file'])){
                $this->_mediaService->addFile([
                    'uploadable_id'     => $document_id,
                    'uploadable_type'   => Document::class,
                    'collection'        => $updates['type'],
                    'file'              => $updates['file']
                ]);
            }

            $result = $this->getDocumentById($document_id);

            return $result;

        }

        public function deleteDocument($document_id)
        {
            $document = $this->getDocumentById($document_id);

            $this->_mediaService->deleteImage(['uploadable_id'      => $document_id,
                                                'uploadable_type'   => Document::class,
                                                'collection'        => $document->type]);

            Document::where("document_id", $document_id)->delete();
        }
    }