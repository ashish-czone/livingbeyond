<?php

namespace Czone\Core\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

class EventLog extends Model
{
    protected $table = 'event_logs';
    protected $primaryKey = 'log_id';
    public $timestamps = false;




}