<?php

namespace Czone\Sales\Payments\Gateways\Simple;

use Czone\Sales\Payments\GatewayInterface;
use Czone\Sales\Payments\PayableInterface;
use Czone\Sales\Payments\PayableOrder;
use Czone\Sales\Payments\PaymentGateway;
use Request;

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

    public function validateGatewayResponse($orderId, $gatewayResponse)
    {
        // TODO: Implement validateGatewayResponse() method.
    }

    public function getPaymentResult($gatewayResponse)
    {

        switch ($gatewayResponse['Status']) {
            case 'AU':
                $paymentResult = self::PAYMENT_RESULT_OK;
                break;
            case 'DE':
                $paymentResult = self::PAYMENT_RESULT_DECLINED;
                break;
            case 'CA':
                $paymentResult = self::PAYMENT_RESULT_CANCELLED_BY_CARDHOLDER;
                break;
            case 'TI':
                $paymentResult = self::PAYMENT_TIMED_OUT;
                break;
            case 'EX':
                $paymentResult = self::PAYMENT_RESULT_FAILED;
                break;
            default:
                $paymentResult = self::PAYMENT_RESULT_FAILED;
                break;
        }
        return $paymentResult;
    }
}