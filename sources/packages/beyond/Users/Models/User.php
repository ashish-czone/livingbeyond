<?php

namespace Beyond\Users\Models;



class User extends \Czone\Core\Users\Models\User
{
    // below fillable is overridden here we are declearing fileds of user model which are only for frontend user and can be changed in user details section of app
    protected $fillable = ['subscription_number','father', 'spouse','mother','revisit_interval','deliver_info_post_death', 'pan', 'aadhaar','address', 'city', 'state', 'pin'];

    public function children()
    {
        return $this->hasMany('Beyond\Users\Models\Children');
    }

    public function confidants()
    {
        return $this->hasMany('Beyond\Users\Models\Confidant');
    }

}