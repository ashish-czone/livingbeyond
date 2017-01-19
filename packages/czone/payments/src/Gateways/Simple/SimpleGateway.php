<?php

namespace Czone\Payments\Gateways\Simple;

use Czone\Payments\GatewayInterface;
use Czone\Payments\PayableInterface;
use Czone\Payments\PayableOrder;
use Czone\Payments\PaymentGateway;

class SimpleGateway implements GatewayInterface
{

    protected $order;

    public function setOrder(PayableInterface $order)
    {
        $this->order = $order;
        return $this;
    }

    public function getPaymentForm()
    {
        // TODO: Implement getPaymentForm() method.
    }

    public function validateGatewayResponse($orderId, $gatewayResponse = null)
    {
        // TODO: Implement validateGatewayResponse() method.
    }

    public function getPaymentResult($gatewayResponse = null)
    {
        // TODO: Implement getPaymentResult() method.
    }
}