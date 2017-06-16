<?php
namespace Czone\Core\Media\Services;

use Czone\Core\Media\Models\Media;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class MediaService{

    public $supportedImageTypes=['png','jpg','jpeg','gif'];

    public function addMedia(array $media, array $thumbnailConfig = null){

        $file = $media['file'];
        //$path = $file->store('uploads', 'public');
        /*****
         *  SAURABH
         */
        $filename   = (isset($media['file_title']) && !empty(trim($media['file_title'])))? str_replace("/", '-',$media['file_title']).'.'.time().'.'.$file->extension() :$media['created_by'].'.'.time().'.'.$file->extension();
        $path   =   $file->storeAs('uploads', $filename, 'public');

        /*****
         *  SAURABH
         */

        if($thumbnailConfig && in_array($file->extension(), $this->supportedImageTypes)){
            $thumbnails = $this->generateThumbnails($path, $thumbnailConfig);
            $media['thumbnails'] = json_encode($thumbnails);
        }
        $metaData = json_encode([
            'extension' => $file->extension(),
            'filesize' => $file->getClientSize()
        ]);

        $media['file_path'] = $path;
        $media['meta_data'] = $metaData;
        $media['file_size'] = $file->getClientSize();

        $mediaId = $this->getMediaId($media);
        if($mediaId){
            $mediaObj = Media::find($mediaId);
            $this->deleteMediaFiles($media);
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

    public function getMedia(){

        $query = $this->getBaseQuery();
        return $query->get();
    }

    protected function getBaseQuery(){

        return $query = Media::select('media.uploadable_id', 'media.uploadable_type', 'media.collection', 'media.file_path', 'media.thumbnails');

    }

    public function deleteMedia($mediaId){

        $media = Media::findOrFail($mediaId);
        $this->deleteMediaFiles($media);
        $media->delete();
    }

    public function editMedia(int $mediaId, array $media, array $thumbnailConfig = null){

        $file = $media['file'];
        //$path = $file->store('uploads', 'public');

        /*****
         *  SAURABH
         */
        //$filename   =   \Auth::id().'_'.time().'.'.$file->extension();
        //$path   =   $file->storeAs('uploads', $filename, 'public');

        $filename   = (isset($media['file_title']) && !empty(trim($media['file_title']))) ? str_replace("/", '-',$media['file_title']).'.'.time().'.'.$file->extension() : $media['created_by'].'.'.time().'.'.$file->extension();
        $path   =   $file->storeAs('uploads', $filename, 'public');

        /*****
         *  SAURABH
         */

        if($thumbnailConfig && in_array($file->extension(), $this->supportedImageTypes)){
            $thumbnails = $this->generateThumbnails($path, $thumbnailConfig);
            $media['thumbnails'] = json_encode($thumbnails);
        }
        $metaData = json_encode([
            'extension' => $file->extension(),
            'filesize' => $file->getClientSize()
        ]);

        $media['file_path'] = $path;
        $media['meta_data'] = $metaData;
        $media['file_size'] = $file->getClientSize();

        $mediaObj = Media::findOrFail($mediaId);
        $this->deleteMediaFiles($mediaObj);
        $mediaObj->update($media);
        return $mediaObj;
    }

    protected function deleteMediaFiles($media){

        if(file_exists(storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.$media['file_path']))){
            unlink(storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.$media['file_path']));

            if(isset($media['thumbnails'])){
                $thumbnails = $media['thumbnails'];

                if($thumbnails){
                    $thumbnails = json_decode($thumbnails);
                    foreach($thumbnails as $thumbnail){
                        if(file_exists(storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.$thumbnail))){
                            unlink(storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.$thumbnail));
                        }
                    }
                }
            }
        }
    }
}

