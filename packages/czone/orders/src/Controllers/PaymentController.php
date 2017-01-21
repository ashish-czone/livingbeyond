<?php

namespace Czone\Orders\Controllers;

use App\Http\Controllers\Controller;
use Czone\Orders\Models\Order;
use Czone\Payments\GatewayInterface;
use Czone\Subscriptions\Events\SubscriptionActivatedEvent;
use Czone\Subscriptions\Events\SubscriptionActivationErrorEvent;
use Czone\Subscriptions\Services\SubscriptionService;
use Illuminate\Support\Facades\App;
use Request;

class PaymentController extends Controller
{
    protected $_gateway;
    protected $_subscriptionService;

    public function __construct(GatewayInterface $gateway, SubscriptionService $subscriptionService)
    {
        $this->_gateway = $gateway;
        $this->_subscriptionService = $subscriptionService;
    }

    public function displayForm($orderId){
        $order = Order::find($orderId);
        $this->_gateway->setOrder($order);

        return view('orders::payment_form', compact('order'));
    }

    public function payment(){

        $request = Request::all();

        if(isset($request['Redirecturl'])){
            $response = ['order_id' => $request['Orderid'], 'amount' => $request['Amount'], 'Status' => 'AU'];
            return redirect()->route('payment.redirectUrl', $response);
        }
    }

    public function callback(){

        $userId = \Auth::id();
        $result = $this->_gateway->getPaymentResult();

        if($result == GatewayInterface::PAYMENT_RESULT_OK){

            $request = Request::all();
            $orderId = $request['order_id'];

            $response = $this->_subscriptionService->activateSubscription($orderId, $userId);
        }else{
            $response = ['success' => 0, 'message' => $result];
        }

        if($response['success']){

            $file = $this->createInvoice($userId, $response);

            event(new SubscriptionActivatedEvent(\Auth::user(), [
                SubscriptionActivatedEvent::DATA_DURATION_TYPE => $response['subscriptionType']->duration_type,
                SubscriptionActivatedEvent::DATA_DURATION => $response['subscriptionType']->duration,
                SubscriptionActivatedEvent::DATA_ATTACHMENT => $file,
                SubscriptionActivatedEvent::DATA_ATTACHMENT_NAME => 'invoice.pdf'
            ]));
        }else{

            event(new SubscriptionActivationErrorEvent(\Auth::user(), []));
        }

        return view('orders::payment_response', compact('response'));
    }

    protected function createInvoice($userId, $data){

        $path = base_path('packages/czone/orders/src/public/invoices/');
        $file = $path . 'subscription_activated_' . $userId . '.pdf';

        $pdf = App::make('dompdf.wrapper');
        //$pdf->loadHTML('<h1>Test</h1>')
        $pdf->loadView('orders::invoice', $data)
            ->setPaper('a4', 'landscape')
            ->save($file)
        ;

        return $file;
    }

}