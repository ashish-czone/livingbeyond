<?php

namespace Czone\Authorization\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'authorization_permission';
    protected $primaryKey = 'permission_id';
    public $timestamps = false;
    protected $fillable = ['title', 'alias', 'group_id', 'created_at', 'updated_at'];

    public static $validationRules = [

        'group_id' => 'required',
        'title' => 'required',

    ];



    public static $validationMessages = [

        'group_id.required' => "Please select 'Group'.",
        'title.required' => "Please enter 'Name'.",

    ];

}