<?php

namespace Czone\Ticket\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'tickets';
    protected $primaryKey = 'ticket_id';
    public $timestamps = false;

    const PERMISSION_CAN_VIEW_TICKETS = 'tickets.can_view_ticket';
    const PERMISSION_CAN_ADD_TICKETS = 'tickets.can_add_ticket';
    const PERMISSION_CAN_EDIT_TICKETS = 'tickets.can_edit_ticket';
    const PERMISSION_CAN_DELETE_TICKETS = 'tickets.can_delete_ticket';

    protected $fillable = ['name', 'email', 'message', 'title', 'user_id', 'ticketable_id', 'ticketable_type', 'closed', 'priority'];

}