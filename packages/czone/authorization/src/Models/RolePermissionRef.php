<?php

namespace Czone\Authorization\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermissionRef extends Model
{
    protected $table = 'authorization_role_permission';
    protected $primaryKey = 'role_permission_id';
    public $timestamps = false;
   // protected $fillable = ['role_id', 'permission_id','created_at', 'updated_at'];


    public static $validationRules = [

        'role_id' => 'required',
        'permission_id' => 'required',

    ];



    public static $validationMessages = [

        'role_id.required' => "Please Select 'Role'.",
        'permission_id.required' => "Please select 'Permission'.",

    ];


}