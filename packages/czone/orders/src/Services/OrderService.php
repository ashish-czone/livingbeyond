<?php
namespace Czone\Orders\Services;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Orders\Models\Order;

class OrderService{

    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function canViewOrders(int $user_id){

    }

    public function canAddOrder(int $user_id){

    }

    public function canEditOrder(int $user_id, int $orderId){

    }

    public function canDeleteOrder(int $user_id, int $orderId){

    }

    public function addOrder(array $order){

        $orderObj = new Order();
        $orderObj->save($order);
        return $orderObj;
    }

    public function getOrderById(int $orderId){

        return Order::find($orderId);
    }

    public function editOrder(int $orderId, array $Order){

    }

    public function deleteOrder(int $orderId){

    }


}