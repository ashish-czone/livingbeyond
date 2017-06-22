<?php
    namespace Beyond\Documents\Services;
    use App\Http\Controllers\Frontend\Beyond\Documents\DocumentsController;
    use Beyond\Documents\Models\Document;
    use Beyond\Investments\Services\InvestmentService;
    use Czone\Core\Media\Services\MediaService;
    use Czone\Core\Users\Models\User;
    use Czone\Core\Users\Services\UserService;
    use Czone\Core\Media\Models\Media;
    use Intervention\Image\Facades\Image;
    use Illuminate\Support\Facades\Storage;
    use DB;

    use Config;

    class DocumentService
    {
        const TYPE_PAN = "PAN";
        const TYPE_ADHAR = "AADHAAR";
        const TYPE_DRIVING_LICENSE = 'DL';
        const TYPE_PASSPORT = 'PASSPORT';
        const TYPE_VOTER_ID = 'VOTER_CARD';
        const TYPE_BIRTH_CERTIFICATE = 'BIRTH_CERTIFICATE';
        const TYPE_MARKSHEET    =   'MARKSHEET';
        const TYPE_CV   =   'CV';
        const TYPE_SALARY_SLIP  = 'SALARY_SLIP';
        const TYPE_FORM_16  =   'FORM_16';
        const TYPE_ITR  =   'ITR';
        const TYPE_BANK_STATEMENT   =   'BANK_STATEMENT';
        const TYPE_REGISTRATION_CERTIFICATE    =   'RC';
        const TYPE_DIRECTOR_IDENTIFICATION_NO_LETTER    =   'DIRECTOR_IDENTIFICATION_NO_LETTER';
        const TYPE_HEALTH_INSURANCE_TPA_CARD    =   'HEALTH_INSURANCE_TPA_CARD';
        const TYPE_IMPORTANT_LETTER    =    'IMP_LETTER';
        const TYPE_THE_EPILOGUE_LETTER =   'THE_EPILOGUE_LETTER';
        const TYPE_WILL =   'WILL';
        const TYPE_OTHER    =   'OTHER';


        protected $_mediaService;
        protected $_userService;
        protected $pdf;

        public function __construct(MediaService $mediaService, UserService $userService, PDF_Alpha $pdf)
        {
            $this->_mediaService = $mediaService;
            $this->_userService  = $userService;
            $this->pdf = $pdf;
        }

        public function getDocumentTypes(){

            return [
                self::TYPE_PAN      => 'PAN',
                self::TYPE_ADHAR    => 'AADHAAR',
                self::TYPE_DRIVING_LICENSE  => 'Driving License',
                self::TYPE_PASSPORT =>  'Passport',
                self::TYPE_VOTER_ID =>  'Voter`s Card',
                self::TYPE_BIRTH_CERTIFICATE    =>   'Birth Certificate',
                self::TYPE_MARKSHEET    =>   'Marksheets/Degrees',
                self::TYPE_CV   =>  'Curriculum Vitae',
                self::TYPE_SALARY_SLIP  =>  'Salary Slips',
                self::TYPE_FORM_16  =>  'Form 16',
                self::TYPE_ITR  =>  'ITR',
                self::TYPE_BANK_STATEMENT   =>  'Bank Statement',
                self::TYPE_REGISTRATION_CERTIFICATE    =>  'Registration Certificates',
                self::TYPE_DIRECTOR_IDENTIFICATION_NO_LETTER    =>  'Director Identification No/Letter',
                self::TYPE_HEALTH_INSURANCE_TPA_CARD    =>  'Health Insurance Policy/TPA Card',
                self::TYPE_IMPORTANT_LETTER =>  'Important Letters/Communications',
                self::TYPE_THE_EPILOGUE_LETTER  =>  'The Epilogue Letter',
                self::TYPE_WILL =>  'Will',
                self::TYPE_OTHER    =>  'Others'

            ];
        }

        public function getSupportedMediaTypes()
        {
            // this array is getting used by vue js for identifying images
            return ['png','jpg','jpeg','gif'];
            // GD Image only supports (jpg, jpeg, png, gif) types excluding pdf, other image file extensions may lead to errors
        }

        protected function getBaseQuery()
        {
            return Document::select('documents.document_id', 'documents.type', 'documents.title', 'documents.epilogue', 'media.file_path', 'media.id as media_id', 'media.meta_data', 'media.thumbnails', 'documents.owner_id as user', 'owner_users.name as owner_name')
                    //->leftJoin('media','media.uploadable_id', '=', 'documents.document_id')
                    ->leftJoin('media', function($join){
                            $join->on('media.uploadable_id', '=', 'documents.document_id');
                            $join->on('media.uploadable_type', '=', DB::raw("'".addslashes(Document::class)."'"));
                    })
                    ->leftJoin('users as owner_users', 'owner_users.id', '=', 'documents.owner_id');
                    //->where('media.uploadable_type', '=', DB::raw("'".addslashes(Document::class)."'"));
        }

        public function addWatermarkToMedia($media_id, $watermark)
        {
            $media = Media::findOrFail($media_id);

            $imgextensions = $this->getSupportedMediaTypes();
            $ext = json_decode($media->meta_data);
            $date = date('d_m_Y');
            if(!Storage::exists('/public/uploads/'.$date)) {
                Storage::makeDirectory('/public/uploads/'.$date);
            }

            $filename = time().'_watermark';

            if(in_array($ext->extension, $imgextensions)){

                //ONLY FOR IMAGES

                $img = Image::make(storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.$media->file_path));

                $width = $img->width();
                $height = $img->height();

                $x = 0;

                $text_distancexposition =   100;
                if(!empty(trim($watermark)))
                {
                    // if watermark left empty then above check not run below code
                    $repeatText = trim($watermark)." ";
                    $paddedString = str_repeat($repeatText, 500);


                    $y = 0;

                    while($y <  $height) {

                        $img->text($paddedString, $x, $y, function($font) {
                            $font->file(public_path('frontend/fonts/arial.ttf'));
                            $font->size(24);
                            $font->color(array(0,0,0, 0.3));
                            $font->align('center');
                            $font->valign('top');
                            //$font->angle(45);
                        });


                        $y += 50;
                    }
                }

                $data = $img->save(storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$date.DIRECTORY_SEPARATOR).$filename.'.'.$ext->extension);

            }else{

                //ONLY FOR PDF

                if($ext->extension=='pdf'){

                    $this->addWatermarkToPdf($watermark, storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.$media->file_path),storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$date.DIRECTORY_SEPARATOR).$filename.'.'.$ext->extension);

                    $data = new \stdClass();
                    $data->mime = 'application/pdf';
                    $data->dirname = storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$date);
                    $data->basename = $filename.'.'.$ext->extension;
                    $data->extension = $ext->extension;
                    $data->filename = $filename;
                }
            }
            $data->url  =   asset('storage'.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$date.DIRECTORY_SEPARATOR.$data->basename);
            $data->dir  =   $date;

            return $data;
        }

        public static function getSizeOfUserDocuments($user_id){

            $occupied   =   Document::leftJoin('media','media.uploadable_id', '=', 'documents.document_id')
                ->where('owner_id', '=', $user_id)
                ->where('media.uploadable_type', '=', DB::raw("'".addslashes(Document::class)."'"))
                ->sum('media.file_size');

            $occupied = round(($occupied/1024)/1024, 1);

            return  ['occupied' =>  $occupied,
                        'allowed' => config('document_config.user_allowed_file_size'),
                // in config file size would be in MB
                        'remaining' => (config('document_config.user_allowed_file_size')-$occupied)
                ];

        }


        private function canUploadThisMedia(int $user_id, $file)
        {
            $filesize = $file->getClientSize();

            $size   =   $this->getSizeOfUserDocuments($user_id);
            $occupied   =   $size['occupied']+round(($filesize/1024)/1024, 1);

            $response   =   $size['allowed'] > $occupied;

            return ($response);
        }

        private function addWatermarkToPdf($watermarkText, $existingFilepath, $newFilepath = null){

            $pagecount = $this->pdf->setSourceFile($existingFilepath);


            // if watermark left empty then above check not run below code
            for($i = 1; $i <= $pagecount; $i++){
                $this->pdf->addPage();//<- moved from outside loop
                $tplidx = $this->pdf->importPage($i);
                $this->pdf->useTemplate($tplidx, 10, 10, 200);
                    // now write some text above the imported page

                $this->pdf->SetFont('Arial', '', 18);
                $this->pdf->SetTextColor(0,0,0);
                $this->pdf->SetXY(10, 10);

                $this->pdf->SetAutoPageBreak(false);
                    //$this->pdf->Rotate(55);
                $this->pdf->SetAlpha(.07);
                $repeatText = trim($watermarkText)." ";
                $paddedString = str_repeat($repeatText, 2000);
                    //$tst=strlen($paddedString);
                    //for($j = 1;$j <= 15; $j++){
                $this->pdf->Write(20, $paddedString);
                    //}

                $this->pdf->SetAlpha(1);
                $this->pdf->Rotate(0);//<-added
            }


            if($newFilepath){
                $this->pdf->Output($newFilepath, 'F');
            }else{
                return $this->pdf->Output('S');
            }
        }

        public function getDocumentsOfUser($userId, array $fillter){

            $query  = $this->getBaseQuery()
                        ->where('documents.owner_id', '=', $userId);

                if(!empty($fillter) && isset($fillter['epilogue']))
                {

                    $query  =   $query->where(function ($q) use($fillter){
                        $q->where('epilogue', '=', $fillter['epilogue'])
                            ->orWhere('type', '=', InvestmentService::OnlyForInvestmentDocuments);
                    });
                }

            $query  =   $query->orderBy('documents.updated_at','desc');

                dd($query->toSql(), $query->getBindings());

            return $query;
        }

        public function getDocumentsOfUserWithPagination($userId){

            $documents  =   $this->getBaseQuery()
                ->where('documents.owner_id', '=', $userId)
                ->orderBy('documents.updated_at','desc')
                ->paginate();

            foreach($documents as $document)
            {
                $document['meta_data'] = json_decode($document['meta_data']);
                $document['thumbnails'] = $document['thumbnails']?json_decode($document['thumbnails']):NULL;
            }

            return $documents;
        }

        public function getDocuments($criteria = []){
            $query = $this->getBaseQuery();

            if(isset($criteria['document_id'])){
                $query->where('documents.document_id', $criteria['document_id']);
            }

            if(isset($criteria['owner_id'])){
                $query->where('documents.owner_id', $criteria['owner_id']);
            }

            if(isset($criteria['type'])){
                $query->where('documents.type', $criteria['type']);
            }

            if(isset($criteria['title'])){
                $query->where('documents.title', 'like', '%'.$criteria['title'].'%');
            }


            $result = $query->get();

            return $result;
        }

        public function getDocumentById($document_id)
        {

            $query = $this->getDocuments(['document_id'=>$document_id]);

            $result = $query->first();

            return $result;

        }

        public function addDocument(array $data)
        {
            if(!empty($data['file']) && !$this->canUploadThisMedia($data['owner_id'], $data['file']))
            {
                return false;
            }

            if(!empty($data['file'])){
                $document = Document::create($data);
                $mediaData = [
                    'file_title'        => $document->title,
                    'uploadable_id'     => $document->document_id,
                    'uploadable_type'   => Document::class,
                    'collection'        => $document->type,
                    'created_by'        => $document->created_by,
                    'file'              => $data['file']
                ];
                $thumbnailConfig = Config::get('document_config.thumbnails');
                $this->_mediaService->addMedia($mediaData, $thumbnailConfig);
            }
            $document = $this->getDocumentById($document->document_id);

            $document->thumbnails = $document->thumbnails?json_decode($document->thumbnails):NULL;

            return $document;
        }// end of addDocument

        public function updateDocument($document_id, array $updates)
        {
            if(!empty($updates['file']) && !$this->canUploadThisMedia(\Auth::id(), $updates['file']))
            {
                return false;
            }

            $result = $this->getDocumentById($document_id);
            // getting media id for update

            $thumbnailConfig = Config::get('document_config.thumbnails');

            if(!empty($updates['file'])){
                $this->_mediaService->editMedia(
                    $result->media_id,
                    [
                        'created_by'        => $result->user,
                        'file_title'        => $updates['title'],
                        'uploadable_id'     => $document_id,
                        'uploadable_type'   => Document::class,
                        'collection'        => $updates['type'],
                        'file'              => $updates['file']
                    ],
                    $thumbnailConfig
                );

                unset($updates['file']);
            }else{
                // if user changes document title the file name will be rename
                $document   =   Document::findOrFail($document_id);

                if(!empty($updates['title']) && $updates['title']!=$document->title)
                {
                    $media  =   Media::findOrFail($result->media_id);
                    $newName    =   $this->renameMedia($updates['title'], $media->file_path);
                    // rename main file
                    rename(storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.$media->file_path), storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.$newName));
                    $media->file_path   =   $newName;

                    //rename thumbnails
                    if(!empty($media->thumbnails))
                    {
                        $media_thumbnails   =   json_decode($media->thumbnails, true);
                        foreach ($thumbnailConfig as $key=>$dimensions)
                        {
                            $newName    =   $this->renameMedia($updates['title'], $media_thumbnails[$key]);
                            rename(storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.$media_thumbnails[$key]), storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.$newName));
                            $media_thumbnails[$key] =   $newName;
                        }
                        $media->thumbnails  =   json_encode($media_thumbnails);
                    }


                    $media->save();
                }
            }



            Document::findOrFail($document_id)
                                ->fill($updates)
                                ->update();




            $result = $this->getDocumentById($document_id);

            $result->thumbnails = $result->thumbnails?json_decode($result->thumbnails):NULL;

            return $result;

        }

        private function renameMedia($newTitle, $oldPath)
        {
            $path_array =   explode(DIRECTORY_SEPARATOR, $oldPath);
            if(is_array($path_array))
            {
                $filename_array =   explode('.', $path_array[1]);
                $filename_array[0]  =  $newTitle;

                $path_array[1]  =   implode('.', $filename_array);
            }

            return implode(DIRECTORY_SEPARATOR, $path_array);
        }

        public function deleteDocument($document_id)
        {
            $document = $this->getDocumentById($document_id);

            $this->_mediaService->deleteMedia($document->media_id);

            Document::where("document_id", $document_id)->delete();
        }

        public function getAllCustomers()
        {
            return $this->_userService->getCustomers();
        }

    }