<?php
    namespace Beyond\Documents\Services;
    use Beyond\Documents\Models\Document;
    use Czone\Media\Services\MediaService;
    use Illuminate\Support\Facades\Auth;
    use Czone\Users\Models\User;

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

        protected function getBaseQuery()
        {
            /*return Document::select('documents.document_id', 'documents.type', 'documents.title', 'media.id as media_id', 'media.file_path')
                            ->leftJoin('media', 'media.uploadable_id', '=', 'document_id');*/

           return Auth::user()->admin?Document::select('documents.document_id', 'documents.type', 'documents.title', 'media.id as media_id', 'media.file_path')
                        ->leftJoin('media', 'media.uploadable_id', '=', 'document_id')->addSelect('users.name as created_name', 'updated_users.name as updated_name')
                    ->leftJoin('users', 'users.id', '=', 'documents.created_by')
                    ->leftJoin('users as updated_users', 'updated_users.id', '=', 'documents.updated_by'):
                Document::select('documents.document_id', 'documents.type', 'documents.title', 'media.id as media_id', 'media.file_path')
                    ->leftJoin('media', 'media.uploadable_id', '=', 'document_id');
        }

        /*
         * created_by and updated_by included in result
         *
         *  returns all records in documents table
         *
         * Note: must be used in controller for admin group
         * */

        protected function adminSelect()
        {
            return self::getBaseQuery()
                        ->orderBy('documents.document_id', 'desc');
        }

        /*
         * created_by and updated_by not included in result
         *
         * returns all records of current logged in user only
         * */

        protected function userSelect()
        {
            return self::getBaseQuery()
                        ->where('documents.created_by', '=', Auth::user()->id)
                        ->orderBy('document_id', 'desc');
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
            $query = Auth::user()->admin? self::adminSelect() : self::userSelect();

            $result = $query->get();

            return $result;

        }

        public function getDocumentById($document_id)
        {

            $query = self::getBaseQuery()
                            ->where('documents.document_id', '=', $document_id);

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

        function getAllUsers()
        {
            return $users = User::all()->except(Auth::id());
        }
    }