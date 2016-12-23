<?php

namespace Czone\Ticket\Controllers;

use App\Http\Controllers\Controller;
//use Czone\Sms\Gateways\Msg91Gateway;
use Softon\Sms\Gateways\GupshupGateway;
use Request;

session_start();
class OtpController extends Controller
{
    public function sendOtp(){

        //$gateway = new Msg91Gateway();
        $gateway = new GupshupGateway();
        //$mobile = Request::input('mobile');

        $mobile = '8744030206';
        dd('sfsdfsd');

        $res = $gateway->sendSms($mobile, '');
    }
}