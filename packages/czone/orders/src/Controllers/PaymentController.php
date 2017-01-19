<?php

namespace Czone\Orders\Controllers;

use App\Http\Controllers\Controller;
use Czone\Orders\Models\Order;
use Czone\Payments\GatewayInterface;

class PaymentController extends Controller
{
    protected $_gateway;

    public function __construct(GatewayInterface $gateway)
    {
        $this->_gateway = $gateway;
    }

    public function displayForm($orderId){
        $order = Order::find($orderId);
        $this->_gateway->setOrder($order);

        return view('orders::payment_form', compact('order'));
    }

}