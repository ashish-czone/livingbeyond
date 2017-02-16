<?php

namespace Beyond\Users\Models;

use Illuminate\Database\Eloquent\Model;

class Children extends Model
{

    protected $table = 'children';
    protected $primaryKey = 'children_id';
    public $timestamps = false;
    protected $fillable = ['user_id','child'];

    public function user()
    {
        return $this->belongsTo('Beyond\User\Models\User');
    }

}