<?php

namespace Czone\Core\Authorization\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use DB;


class UserRole extends Model
{
    protected $table = 'authorization_user_role';
    protected $primaryKey = 'user_role_id';
    protected $fillable = ['role_id', 'user_id','created_at', 'updated_at'];

    const ROLE_SUBSCRIBER = 'subscriber';

    public static $validationRules = [

        'role_id' => 'required',
        'user_id' => 'required',
    ];

    public static $validationMessages = [

        'role_id.required' => "Please Select 'Role'.",
        'user_id.required' => "Please select 'User'.",
    ];
}