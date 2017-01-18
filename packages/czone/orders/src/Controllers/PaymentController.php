<?php

namespace Czone\Orders\Controllers;

use Czone\Orders\Models\Order;

class PaymentController extends Controller
{
    protected $_order;
    protected $_gateway;

    public function __construct(GatewayInterface $gateway)
    {
        $this->_gateway = $gateway;
    }

    public function displayForm($orderId){
        $order = Order::find($orderId);
        $this->_gateway->setOrder($order);
    }

}