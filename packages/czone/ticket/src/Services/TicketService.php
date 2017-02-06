<?php

namespace Czone\Ticket\Services;
use Czone\Authorization\Services\AuthorizationService;
use Czone\Projects\Models\Project;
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

        $ticketObj = Ticket::create($ticket);
        return $ticketObj;
    }

    public function deleteTicket($ticketId){

        $ticket = Ticket::findOrFail($ticketId);
        $ticket->delete();
    }

    public function closeTicket($ticketId){

    }

    public function getTickets(array $criteria = []){

        $query = $this->getBaseQuery();

        if(isset($criteria['email'])){
            $query->where('tickets.email', 'like', '%'.$criteria['email'].'%');
        }

        if(isset($criteria['name'])){
            $query->where('tickets.name', 'like', '%'.$criteria['name'].'%');
        }

        $tickets = $query->get();
        return $tickets;
    }

    public function getProjectById($ticketId){

        $query = $this->getBaseQuery();
        return $query->where('ticket_id', $ticketId)
            ->first();
    }

    public function getProjectTickets(){

        $query = $this->getBaseQuery();
        $tickets = $query
            ->where('tickets.ticketable_type', Project::class)
            ->get()
            ;
        return $tickets;
    }

    public function getBaseQuery(){

        return Ticket::select('tickets.ticket_id', 'tickets.name', 'tickets.email', 'tickets.message', 'tickets.title', 'tickets.user_id', 'tickets.created_at', 'tickets.ticketable_id', 'tickets.ticketable_type', 'tickets.closed', 'tickets.priority');
    }

    public function editTicket(int $ticketId, array $ticket){

        $ticketObj = Ticket::findOrFail($ticketId);
        $ticketObj->update($ticket);
        return $ticketObj;
    }
}