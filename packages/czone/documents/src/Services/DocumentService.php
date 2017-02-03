<?php
    namespace Czone\Documents\Services;
    use Czone\Documents\Models;
    use Czone\Media\Services\MediaService;

    class DocumentService
    {
        const TYPE_PAN="PAN";
        const TYPE_ADHAR="ADH";

        public function getDocumentTypes(){

            return [
                self::TYPE_PAN => 'Pan',
                self::TYPE_ADHAR => 'Adhar'
            ];
        }
    }