<?php
namespace Czone\Media\Services;

use Czone\Media\Models\Media;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class MediaService{

    public function addFile(array $media, array $thumbnailConfig = null){

        $file = $media['file'];
        $path = $file->store('uploads', 'public');

        if($thumbnailConfig){
            $thumbnails = $this->generateThumbnails($path, $thumbnailConfig);
            $media['thumbnails'] = json_encode($thumbnails);
        }
        $metaData = json_encode([
            'extension' => $file->extension(),
            'filesize' => $file->getClientSize()
        ]);

        $media['file_path'] = $path;
        $media['meta_data'] = $metaData;

        $mediaId = $this->getMediaId($media);
        if($mediaId){
            $mediaObj = Media::find($mediaId);
            $mediaObj->update($media);
        }else{
            $mediaObj = Media::create($media);
        }
        return $mediaObj;
    }

    protected function generateThumbnails($path, array $thumbnailConfig){

        $pos = strrpos($path, '.');
        $thumbnails = [];

        foreach($thumbnailConfig as $key => $config){

            $thumbnail = substr($path,0,($pos)).'_'.$config['width'].'_'.$config['height'].substr($path,$pos);
            Image::make(public_path('storage'.DIRECTORY_SEPARATOR.$path))
                ->resize($config['width'], $config['height'])
                ->save(public_path('storage'.DIRECTORY_SEPARATOR.$thumbnail))
                ;

            $thumbnails[$key] = $thumbnail;
        }
        return $thumbnails;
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

    public function deleteImage(array $media){

        $mediaId = $this->getMediaId($media);
        $mediaObj = Media::find($mediaId);

        Storage::delete($mediaObj->file_path);
        $thumbnails = $mediaObj->thumbnails;
        if($thumbnails){
            $thumbnails = json_decode($thumbnails);
            foreach($thumbnails as $thumbnail){
                Storage::delete($thumbnail);
            }
        }

        $mediaObj->delete();
    }
}

