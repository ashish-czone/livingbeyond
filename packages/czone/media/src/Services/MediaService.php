<?php
namespace Czone\Media\Services;

use Czone\Notifications\Models\Media;

class MediaService{

    public function addFile(array $data){

        $file = $data['file'];
        $path = $file->store(__DIR__.'../public/uploads');

        $metaData = json_encode([
            'extension' => $file->extension(),
            'filesize' => $file->getClientSize()
        ]);

        $media = new Media();
        $media->uploadable_id = $data['uploadable_id'];
        $media->uploadable_type = $data['uploadable_type'];
        $media->collection = $data['collection'];
        $media->created_by = $data['created_by'];
        $media->file_path = $path;
        $media->meta_data = $metaData;
        return $media->save();
    }

    public function getFiles($data, $collection){

        $query = Media::select('uploadable_id', '	uploadable_type', 'collection', 'file_path')
            ->where('collection', $collection)
            ;
        return $query->get();
    }
}

