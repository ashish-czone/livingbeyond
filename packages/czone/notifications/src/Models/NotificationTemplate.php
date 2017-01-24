<?php

namespace Czone\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    protected $table = 'notification_templates';
    protected $primaryKey = 'template_id';
    public $timestamps = false;

    const PERMISSION_CAN_VIEW_TEMPLATES = 'templates.can_view_template';
    const PERMISSION_CAN_EDIT_TEMPLATES = 'templates.can_edit_template';

    protected $fillable = ['event_id', 'channel', 'subject', 'body'];

    protected $appends = ['edit_url', 'update_url'];

    public function getEditUrlAttribute(){
        return route('admin.template.edit', $this->template_id);
    }

    public function getUpdateUrlAttribute(){
        return route('admin.template.update', $this->template_id);
    }

    public static $validationRules = [

        'body'  => 'required'
    ];

    public static $validationMessages = [


        'body.required' => "Please enter 'Body'."
    ];
}