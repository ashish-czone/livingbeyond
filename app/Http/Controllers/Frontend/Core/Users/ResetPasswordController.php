<?php

namespace App\Http\Controllers\Frontend\Core\Users;

use App\Http\Controllers\FrontendController;
use Czone\Sms\Gateways\SmsGatewayInterface;
use Czone\Core\Users\Models\User;
use Czone\Core\Users\Models\VerificationCode;
use Czone\Core\Users\Requests\ResetPasswordRequest;
use Czone\Core\Users\Services\UserService;
use Response;
use Request;
use Illuminate\Support\Str;


class ResetPasswordController extends FrontendController
{

    protected  $_smsGateway;
    protected $_userService;

    public function __construct(SmsGatewayInterface $smsGateway, UserService $userService){
        parent::__construct();
        $this->_smsGateway = $smsGateway;
        $this->_userService = $userService;
    }

    public function resetPassword($code)
    {
        $verificationCode['code'] = $code;
        $verificationCode['purpose'] = VerificationCode::FORGOT_PASSWORD_EMAIL;
        $response = $this->_userService->verifyCode($verificationCode);

        if($response){
            $user = $this->_userService->getUserByEmail($response['email']);
        }
        return view('core.users.password_reset', compact('user'));
    }

    /**
     * Reset the given user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function reset(ResetPasswordRequest $resetPasswordRequest)
    {
        $request = Request::all();
        $userId = $request['id'];
        $request['password'] = \Hash::make(@$request['password']);
        $user = $this->_userService->updateProfile($userId, $request);

        if($user){
            $response = ['success' => 1];
        }else{
            $response = ['success' => 0];
        }
        return response()->json($response);
    }


    /**
     * Reset the given user's password.
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @param  string  $password
     * @return void
     */
    protected function resetUserPassword($user, $password)
    {
        $user->forceFill([
            'password' => bcrypt($password),
            'remember_token' => Str::random(60),
        ])->save();

        $this->guard()->login($user);
    }

    public function sendForgotPasswordOtp(Request $request){

        $email = $request->json('email');
        $user = User::select('id', 'mobile')
            ->where('email', $email)
            ->first()
            ;
        if($user){
            $otp = $this->_userService->createOtp($user->toArray());
            $message = 'Your verification code is '. $otp->code;
            $this->_smsGateway->sendOtp($user->mobile, $message);
            $result = ['success' => 1, 'user' => $user];
        }else{
            $result = ['success' => 0];
        }
        return $result;
    }

    public function verifyOtp(){

        $request = Request::all();

        $response = $this->_smsGateway->verifyBySendOtp($request);

        if($response){

            // Below line for User Login after the signup
            //$login = \Auth::loginUsingId($id, false);
            // Below line for get User details and send to API
            //$user_details = (@$login) ? \Auth::User() : '';

            return response()->json(['success' => 1]);
        }

        return response()->json(['success' => 0]);
    }
}
