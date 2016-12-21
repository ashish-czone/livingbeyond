<?php

namespace Czone\Authentication\Models;

use Illuminate\Database\Eloquent\Model;

class UserRoles extends Model
{
    protected $table = 'user_roles';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['role_id', 'user_id','created_at', 'updated_at'];


    public static $validationRules = [

        'role_id' => 'required',
        'user_id' => 'required',

    ];



    public static $validationMessages = [

        'role_id.required' => "Please Select 'Role'.",
        'user_id.required' => "Please select 'User'.",

    ];


}