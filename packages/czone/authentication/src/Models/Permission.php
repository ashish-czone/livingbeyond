<?php

namespace Czone\Authentication\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'permissions';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['title', 'alias', 'permission_group_id', 'created_at', 'updated_at'];

    public static $validationRules = [

        'title' => 'required',

    ];



    public static $validationMessages = [

        'title.required' => "Please enter 'Name'.",

    ];

}