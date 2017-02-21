<?php

namespace Czone\Crm\Clients\Models;

use Czone\Core\Users\Models\User;
use Illuminate\Database\Eloquent\Builder;

class Client extends User {

    const ROLE_TITLE = 'client';

    public static function boot()
    {
        parent::boot();
        static::addGlobalScope('client', function (Builder $builder){
            return $builder->join('roles as rle', 'rle.user_id', '=', 'users.id')
                ->where('rle.title', '=', self::ROLE_TITLE)
                ;
        });
    }


}