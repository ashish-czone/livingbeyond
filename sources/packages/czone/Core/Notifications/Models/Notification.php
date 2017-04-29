<?php

namespace Czone\Core\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'notification_id';
    public $timestamps = false;
    protected $perPage = 15;


    public function getDataAttribute($value){
        return json_decode($value);
    }


}