<?php
namespace Czone\Ecommerce\Orders\Services;

use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Ecommerce\Orders\Models\Order;

class OrderService{

    public function addOrder(array $order){

        $orderObj = Order::create($order);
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