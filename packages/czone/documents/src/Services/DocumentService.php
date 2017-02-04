<?php
    namespace Czone\Documents\Services;
    use Czone\Documents\Models\Document;
    use Czone\Media\Services\MediaService;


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

        public function addDocument(array $request)
        {
            if($request['file'])
            {
                $doc= new Document();
                //dd($request);
                if(isset($request['id']) && $request['id'])
                {
                    // @UPDATE
                    $doc= Document::findOrFail($request['id']);
                    $doc->updated_by=\Auth::id();
                    //created by not requried to set here
                }
                else
                {
                    // @CREATE
                    $doc->created_by=\Auth::id();
                    $doc->updated_by=\Auth::id();
                }

                $doc->type=$request['type'];
                $doc->title=$request['title'];
                $doc->save();

                    $request['uploadable_id'] = $doc->id;
                    $request['uploadable_type'] = Document::class;
                    $request['collection'] = $doc->type;
                    $request['created_by'] = \Auth::id();
                    //$thumbnailConfig = Config::get('users.thumbnails.profile');

                    $media=$this->_mediaService->addFile($request);
                    dd($media);


            }//end of if checking for file in request
        }// end of addDocument
    }