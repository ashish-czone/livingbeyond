<?php

namespace Czone\Core\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $table = 'notification_logs';
    protected $primaryKey = 'log_id';
    public $timestamps = false;




}