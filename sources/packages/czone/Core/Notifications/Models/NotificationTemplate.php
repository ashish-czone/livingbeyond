<?php

namespace Czone\Core\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    protected $table = 'notification_templates';
    protected $primaryKey = 'template_id';
    public $timestamps = false;

    const PERMISSION_CAN_VIEW_TEMPLATES = 'templates.can_view_template';
    const PERMISSION_CAN_EDIT_TEMPLATES = 'templates.can_edit_template';

    protected $fillable = ['event_id', 'channel', 'subject', 'body'];

}