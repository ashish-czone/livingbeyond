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

    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function canAddTicket(){

    }

    public function addTicket(array $ticket){

    }

    protected function isTicketOwner($userId, $ticketId){

    }

    public function canDeleteTicket($userId, $ticketId){
        if($this->_authorizationService->hasPermission($userId, 'tickets.can_delete_ticket') ||
            ($this->_authorizationService->hasPermission($userId, 'tickets.can_delete_own_ticket') && $this->isTicketOwner($userId, $ticketId))){
            return true;
        }else{
            return false;
        }
    }

    public function deleteTicket($ticketId){

        $ticket = Ticket::findOrFail($ticketId);
        try{
            $ticket->delete();
            $result = ['success' => 1];
        }catch (Exception $e){
            $result = ['success' => 0, 'message' => $e->getMessage()];
        }
        return $result;
    }

    public function canCloseTicket($userId){

    }

    public function closeTicket($ticketId){

    }

    public function canViewTickets($userId){

        return $this->_authorizationService->hasPermission($userId, 'tickets.can_view_ticket');
    }

    public function getTickets(array $criteria){

        $tickets = Ticket::all()
           ;
        return $tickets;
    }
}