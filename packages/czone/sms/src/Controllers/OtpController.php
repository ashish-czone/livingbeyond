<?php

namespace Czone\Sms\Controllers;

use App\Http\Controllers\Controller;
use Czone\Sms\Gateways\Msg91Gateway;
use Request;
use Response;
use JWTAuth;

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
        $id = Request::input('id');

        $data = ['mobileNumber' => $mobile, 'oneTimePassword' => $code];
        $response = json_decode($gateway->verifyBySendOtp($data));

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