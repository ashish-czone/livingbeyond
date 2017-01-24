<?php

namespace Czone\Ticket\Services;
use Czone\Authorization\Services\AuthorizationService;
use Czone\Ticket\Models\Ticket;

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 7/1/17
 * Time: 5:04 PM
 */
class TicketService
{

    public function addTicket(array $ticket){

    }

    public function deleteTicket($ticketId){

        $ticket = Ticket::findOrFail($ticketId);
        $ticket->delete();
    }

    public function closeTicket($ticketId){

    }

    public function getTickets(array $criteria = []){

        $tickets = Ticket::all()
           ;
        return $tickets;
    }
}