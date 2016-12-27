<?php

namespace Czone\Authorization\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'authorization_role';
    protected $primaryKey = 'role_id';
    public $timestamps = false;
    protected $fillable = ['title', 'alias', 'created_at', 'updated_at'];

    public static $validationRules = [

        'title' => 'required|unique:authorization_role',

    ];



    public static $validationMessages = [

        'title.required' => "Please enter 'Name'.",

    ];

    public static function hasPermission($permission_arr = [], $user_id = NULL )
    {


    }
}