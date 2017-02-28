<?php

namespace App\Http\Controllers\Frontend\Sms;

use App\Http\Controllers\FrontendController;
use Czone\Sms\Gateways\SmsGatewayInterface;
use Request;
use Response;

class OtpController extends FrontendController
{
    protected  $_smsGateway;

    public function __construct(SmsGatewayInterface $smsGateway){
        parent::__construct();

        $this->_smsGateway = $smsGateway;
    }

    public function sendOtp(){

        $mobile = Request::input('mobile');
        return $this->_smsGateway->sendOtp($mobile);
    }

    public function verifyOtp(){

        $mobile = Request::input('mobile');
        $code = Request::input('code');
        $id = Request::input('id');

        $data = ['mobileNumber' => $mobile, 'oneTimePassword' => $code];
        $response = json_decode($this->_smsGateway->verifyBySendOtp($data));

        if($response->message == 'NUMBER VERIFIED SUCCESSFULLY'){

            // Below line for User Login after the signup
            $login = \Auth::loginUsingId($id, false);
            // Below line for get User details and send to API
            $user_details = (@$login) ? \Auth::User() : '';

            $response = ['status' => 'success', 'user' => $user_details];
        }

        return response()->json($response);
    }
}