<?php

namespace Czone\Core\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationEvent extends Model
{
    protected $table = 'notification_events';
    protected $primaryKey = 'event_id';
    public $timestamps = false;

    ///protected $fillable = ['name', 'email', 'message', 'created_at', 'updated_at'];



}