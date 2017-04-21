<?php

namespace Czone\Core\Media\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['uploadable_id', 'uploadable_type', 'collection', 'created_by', 'file_path', 'meta_data', 'thumbnails', 'file_size'];

    // cast property decodes json to array from database
    // getting used investments edit
    /*protected $casts = [
        'thumbnails' => 'array',
        'meta_data' =>  'array'
    ];*/


}