<?php
namespace Czone\Orders\Services;

use Czone\Orders\Models\Order;

class OrderService{

    public function addOrder(array $order){

        try{
            $order = Order::create($order);
            $order = $this->getOrderById($order->order_id);
            $result = ['success' => 1, 'order' => $order];
        }catch (Exception $e){
            $result = ['success' => 0, 'message' => $e->getMessage()];
        }
        return $result;
    }

    public function getOrderById(int $orderId){

        return Order::find($orderId);
    }
}