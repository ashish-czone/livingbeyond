<?php

namespace Czone\Ticket\Services;
use Czone\Authorization\Services\AuthorizationService;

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

    }

    public function canCloseTicket($userId){

    }

    public function closeTicket($ticketId){

    }

    public function canViewTickets($userId){

    }

    public function getTickets(array $criteria){

    }
}