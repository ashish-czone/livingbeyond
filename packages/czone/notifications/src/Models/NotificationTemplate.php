<?php

namespace Czone\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    protected $table = 'notification_templates';
    protected $primaryKey = 'template_id';
    public $timestamps = false;

    ///protected $fillable = ['name', 'email', 'message', 'created_at', 'updated_at'];



}