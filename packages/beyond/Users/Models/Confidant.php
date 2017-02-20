<?php

namespace Beyond\Users\Models;

use Illuminate\Database\Eloquent\Model;

class Confidant extends Model
{

    protected $table = 'confidants';
    protected $primaryKey = 'confidant_id';
    public $timestamps = false;
    protected $fillable = ['user_id','name','email','address','phone','notify_confidant'];

    public function user()
    {
        return $this->belongsTo('Beyond\User\Models\User');
    }

}