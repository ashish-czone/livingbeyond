<?php

namespace Czone\Ticket\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'ticket';
    protected $primaryKey = 'ticket_id';
    public $timestamps = false;

    const PERMISSION_CAN_VIEW_SUBSCRIPTIONS = 'subscriptions.can_view_subscription';
    const PERMISSION_CAN_ADD_SUBSCRIPTIONS = 'subscriptions.can_add_subscription';

    protected $appends = ['delete_url'];


    protected $fillable = ['name', 'email', 'message', 'created_at', 'updated_at'];

    public static $validationRules = [
        'name' => 'required',
        'email' => 'required|email',
        'message'  => 'required',
    ];

    public static $validationMessages = [
        'name.required' => "Please enter 'Name'.",
        'email.required' => "Please enter 'Email'.",
        'message.required' => "Please enter 'Message'.",
    ];

    public function getDeleteUrlAttribute(){
        return route('admin.ticket.delete', $this->ticket_id);
    }
}