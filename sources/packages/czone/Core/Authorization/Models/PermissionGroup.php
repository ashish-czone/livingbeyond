<?php

namespace Czone\Core\Authorization\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionGroup extends Model
{
    protected $table = 'authorization_permission_group';
    protected $primaryKey = 'group_id';

    protected $fillable = ['title', 'created_at', 'updated_at'];

    public static $validationRules = [

        'title' => 'required|unique:authorization_permission_group',

    ];



    public static $validationMessages = [

        'title.required' => "Please enter 'Title'.",

    ];


}