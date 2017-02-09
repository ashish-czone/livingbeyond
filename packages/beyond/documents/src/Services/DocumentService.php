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
            return Document::select('documents.document_id', 'documents.type', 'documents.title', 'documents.owner_id as user', 'media.id as media_id', 'media.file_path')
                    ->leftJoin('media', 'media.uploadable_id', '=', 'document_id');
        }

        /*
         * owner_name,created_name and updated_name included in result
         *
         *  returns all records in documents table
         *
         * Note: must be used in controller for admin group
         * */

        protected function adminSelect()
        {
            return self::getBaseQuery()
                        ->addSelect('users.name as created_name', 'updated_users.name as updated_name','owner_users.name as owner_name')
                        ->leftJoin('users', 'users.id', '=', 'documents.created_by')
                /*for created by id to name text*/

                        ->leftJoin('users as updated_users', 'updated_users.id', '=', 'documents.updated_by')

                        ->leftJoin('users as owner_users', 'owner_users.id', '=', 'documents.owner_id')
                /*for owner id to name text*/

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
                        ->where('documents.owner_id', '=', Auth::user()->id)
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
            $query = Auth::user()->admin ? self::adminSelect() : self::userSelect();

            $result = $query->get();

            return $result;

        }

        public function getDocumentById($document_id)
        {

            $query = Auth::user()->admin ? self::adminSelect() : self::userSelect();

            $query=$query->where('documents.document_id', '=', $document_id);

            //dd($query->toSql());

            $result = $query->first();

            return $result;

        }

        public function updateDocument($document_id, array $updates)
        {
            $result = $this->getDocumentById($document_id);
            // getting media id for update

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

                unset($updates['file']);
            }

            Document::where('document_id', $document_id)
                                ->update($updates);

            $result = $this->getDocumentById($document_id);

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