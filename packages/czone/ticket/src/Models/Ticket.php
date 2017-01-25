<?php

namespace Czone\Ticket\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'tickets';
    protected $primaryKey = 'ticket_id';
    public $timestamps = false;

    const PERMISSION_CAN_VIEW_TICKETS = 'tickets.can_view_ticket';
    const PERMISSION_CAN_DELETE_TICKETS = 'tickets.can_delete_ticket';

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