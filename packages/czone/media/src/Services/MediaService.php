<?php
namespace Czone\Media\Services;

use Czone\Media\Models\Media;

class MediaService{

    public function addFile(array $media){

        /*$file = $data['file'];
        $path = $file->store(__DIR__.'../public/uploads');

        $metaData = json_encode([
            'extension' => $file->extension(),
            'filesize' => $file->getClientSize()
        ]);

        $mediaObj = new Media();

        $mediaObj->uploadable_id = $media['uploadable_id'];
        $mediaObj->uploadable_type = $media['uploadable_type'];
        $mediaObj->collection = $media['collection'];
        $mediaObj->created_by = $media['created_by'];
        $mediaObj->file_path =  $media['file'];
        $mediaObj->meta_data = '';
        */

        $mediaId = $this->getMediaId($media);
        if($mediaId){
            $mediaObj = Media::find($mediaId);
            $mediaObj->update($media);
        }else{
            $mediaObj = Media::create($media);
        }
        return $mediaObj;
    }

    protected function getMediaId($media){

        return Media::select('id')
            ->where('media.uploadable_id', $media['uploadable_id'])
            ->where('media.uploadable_type', $media['uploadable_type'])
            ->where('media.collection', $media['collection'])
            ->value('id')
            ;
    }

    public function getFiles($data, $collection){

        $query = Media::select('uploadable_id', '	uploadable_type', 'collection', 'file_path')
            ->where('collection', $collection)
            ;
        return $query->get();
    }
}

