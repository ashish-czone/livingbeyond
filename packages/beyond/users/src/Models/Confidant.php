<?php

namespace Beyond\Users\Models;

use Illuminate\Database\Eloquent\Model;

class Confidant extends Model
{

    protected $table = 'confidants';
    protected $primaryKey = 'confidant_id';
    public $timestamps = false;

}