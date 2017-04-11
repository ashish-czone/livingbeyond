<?php

namespace Czone\Core\Media\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['uploadable_id', 'uploadable_type', 'collection', 'created_by', 'file_path', 'meta_data', 'thumbnails', 'file_size'];

    protected $appends  =   ['meta_data_decoded'];

    public function getMetaDataDecodedAttribute(){
        return json_decode($this->meta_data, true);
    }

}