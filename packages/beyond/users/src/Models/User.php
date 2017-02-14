<?php

namespace Beyond\Users\Models;



class User extends \Czone\Users\Models\User
{

    protected $fillable = ['email', 'name', 'mobile', 'password', 'status', 'created_at', 'is_super_admin', 'device_token', 'father_name', 'pan', 'aadhaar'];

    public function children()
    {
        return $this->hasMany('Beyond\Users\Models\Children');
    }

    public function confidants()
    {
        return $this->hasMany('Beyond\Users\Models\Confidant');
    }

}