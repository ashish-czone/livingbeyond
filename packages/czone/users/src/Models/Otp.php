<?php

namespace Czone\Users\Models;

use Illuminate\Database\Eloquent\Model;

class Otp  extends Model{

    protected $table = 'otp';
    protected $primaryKey = 'id';

    protected $fillable = ['code', 'email', 'mobile'];


}