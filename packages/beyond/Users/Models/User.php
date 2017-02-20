<?php

namespace Beyond\Users\Models;



class User extends \Czone\Core\Users\Models\User
{

    protected $fillable = ['father', 'spouse','mother','revisit_interval','deliver_info_post_death'];

    public function children()
    {
        return $this->hasMany('Beyond\Users\Models\Children');
    }

    public function confidants()
    {
        return $this->hasMany('Beyond\Users\Models\Confidant');
    }

}