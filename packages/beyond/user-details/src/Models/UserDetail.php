<?php

namespace Beyond\UserDetails\Models;

use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{

    protected $table = 'user_details';
    protected $primaryKey = 'user_detail_id';
    public $timestamps = false;

}