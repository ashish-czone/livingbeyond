<?php

namespace Czone\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    protected $table = 'notification_templates';
    protected $primaryKey = 'template_id';
    public $timestamps = false;

    ///protected $fillable = ['name', 'email', 'message', 'created_at', 'updated_at'];

    protected $appends = ['edit_url', 'save_url'];

    public function getEditUrlAttribute(){
        return route('admin.template.edit', $this->template_id);
    }

    public function getSaveUrlAttribute(){
        return route('admin.template.store', $this->template_id);
    }

    public static $validationRules = [

        'body'  => 'required'
    ];

    public static $validationMessages = [


        'body.required' => "Please enter 'Body'."
    ];
}