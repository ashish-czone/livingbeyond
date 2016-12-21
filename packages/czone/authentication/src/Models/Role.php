<?php

namespace Czone\Authentication\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['title', 'alias', 'created_at', 'updated_at'];

    public static $validationRules = [

        'title' => 'required|unique:roles',

    ];



    public static $validationMessages = [

        'title.required' => "Please enter 'Name'.",

    ];

    public static function hasPermission($permission_arr = [], $user_id = NULL )
    {


    }
}