<?php

namespace Czone\Users\Controllers;

use App\Http\Controllers\Controller;
use Czone\Sms\Gateways\SmsGatewayInterface;
use Czone\Users\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use Validator;
use Response;
use DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;


class ResetPasswordController extends Controller
{

    protected  $_smsGateway;

    public function __construct(SmsGatewayInterface $smsGateway){

        $this->_smsGateway = $smsGateway;
    }

    public function showResetForm(Request $request, $token = null)
    {
        return view('users::password_reset')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    /**
     * Reset the given user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function reset(Request $request)
    {

        $validator = Validator::make($request->all(), $this->rules(), $this->validationErrorMessages());
        $results = [];

        if ($validator->passes()) {

            // Here we will attempt to reset the user's password. If it is successful we
            // will update the password on an actual user model and persist it to the
            // database. Otherwise we will parse the error and return the response.
            $response = $this->broker()->reset(
                $this->credentials($request), function ($user, $password) {
                $this->resetPassword($user, $password);
            }
            );

            // If the password was successfully reset, we will redirect the user back to
            // the application's home authenticated view. If there is an error we can
            // redirect them back to where they came from with their error message.
            return $response == Password::PASSWORD_RESET
                ? $this->sendResetResponse($response)
                : $this->sendResetFailedResponse($request, $response);
        }else
        {
            $results=   ['status' => 'error', 'details' => $validator->errors()];

        }

        return Response::json($results);

    }

    /**
     * Get the password reset validation rules.
     *
     * @return array
     */
    protected function rules()
    {
        return [
            'token' => 'required', 'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ];
    }

    /**
     * Get the password reset validation error messages.
     *
     * @return array
     */
    protected function validationErrorMessages()
    {
        return [];
    }

    /**
     * Get the password reset credentials from the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function credentials(Request $request)
    {
        return $request->only(
            'email', 'password', 'password_confirmation', 'token'
        );
    }

    /**
     * Reset the given user's password.
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @param  string  $password
     * @return void
     */
    protected function resetPassword($user, $password)
    {
        $user->forceFill([
            'password' => bcrypt($password),
            'remember_token' => Str::random(60),
        ])->save();

        $this->guard()->login($user);
    }

    /**
     * Get the response for a successful password reset.
     *
     * @param  string  $response
     * @return \Illuminate\Http\Response
     */
    protected function sendResetResponse($response)
    {

            $results=   ['status' => 'success', 'details' => [trans($response)], 'redirect_url' => route('welcome')];
            return Response::json($results);


    }

    /**
     * Get the response for a failed password reset.
     *
     * @param  \Illuminate\Http\Request
     * @param  string  $response
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function sendResetFailedResponse(Request $request, $response)
    {

            $results=   ['status' => 'error', 'details' => [trans($response)]];
            return Response::json($results);


    }

    /**
     * Get the broker to be used during password reset.
     *
         * @return \Illuminate\Contracts\Auth\PasswordBroker
     */
    public function broker()
    {
        return Password::broker();
    }

    /**
     * Get the guard to be used during password reset.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard();
    }

    public function redirectPath()
    {
        return property_exists($this, 'redirectTo') ? $this->redirectTo : '/login';
    }

    public function sendForgotPasswordOtp(Request $request){

        $email = $request->json('email');
        $user = User::select('id', 'mobile')
            ->where('email', $email)
            ->first()
            ;
        if($user){
            $response = json_decode($this->_smsGateway->sendOtp($user->mobile));
            $result = ['status' => 'success', 'user' => $user, 'otpResponse' => $response->message];
        }else{
            $result = ['status' => 'error'];
        }
        return $result;
    }
}
