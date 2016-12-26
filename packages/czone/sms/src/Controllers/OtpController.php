<?php

namespace Czone\Sms\Controllers;

use App\Http\Controllers\Controller;
use Czone\Sms\Gateways\Msg91Gateway;
use Request;

class OtpController extends Controller
{
    public function sendOtp(){

        $gateway = new Msg91Gateway();
        //$mobile = Request::input('mobile');

        $mobile = '8744030206';
        dd('test');

        $res = $gateway->sendSms($mobile, '');
    }
}