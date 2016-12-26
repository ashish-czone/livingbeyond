<?php

namespace Czone\Sms\Controllers;

use App\Http\Controllers\Controller;
use Czone\Sms\Gateways\Msg91Gateway;
use Request;
use Response;

class OtpController extends Controller
{
    public function sendOtp(){

        $gateway = new Msg91Gateway();

        $mobile = Request::input('mobile');
        //$mobile = '7838327055';

        return $gateway->sendSms($mobile, '');
    }

    public function verifyOtp(){

        $gateway = new Msg91Gateway();

        $mobile = Request::input('mobile');
        $code = Request::input('code');
        $data = ['mobileNumber' => $mobile, 'oneTimePassword' => $code];

        return $gateway->verifyBySendOtp($data);
    }
}