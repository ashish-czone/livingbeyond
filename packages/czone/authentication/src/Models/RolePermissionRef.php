<?php

namespace Czone\Authentication\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermissionRef extends Model
{
    protected $table = 'role_permission_ref';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['role_id', 'permission_id','created_at', 'updated_at'];


    public static $validationRules = [

        'role_id' => 'required',
        'permission_id' => 'required',

    ];



    public static $validationMessages = [

        'role_id.required' => "Please Select 'Role'.",
        'permission_id.required' => "Please select 'Permission'.",

    ];


}