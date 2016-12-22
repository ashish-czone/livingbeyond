<?php

namespace Czone\Users\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use Czone\Users\Models\User;
use Validator;
use Response;
use DB;
class UsersController extends Controller
{

    public function index()
    {
        $users = User::all();
        return view('users::users.list', compact('users'));
    }

    protected function forgotPassword()
    {
        return view('users::users.forgot_password');
    }

    public function sendResetLinkEmail(Request $request)
    {


        $request = $request->all();


        $validator = Validator::make($request, User::$validationForgotPasswordRules, User::$validationForgotPasswordMessages);
        if ($validator->passes()) {


            // We will send the password reset link to this user. Once we have attempted
            // to send the link, we will examine the response then see the message we
            // need to show to the user. Finally, we'll send out a proper response.
            $userCredentials = [];
            $userCredentials['email'] = $request['email'];
            $response = $this->broker()->sendResetLink(
                $userCredentials
            );

            if ($response === Password::RESET_LINK_SENT) {


                if(defined('CALLED_VIA_API')) {

                    $results=   ['status' => 'success', 'details' => trans($response)];
                    return Response::json($results);

                }else
                {

                    return back()->with('status', trans($response));

                }
            }

            // If an error was returned by the password broker, we will get this message
            // translated so we can notify a user of the problem. We'll redirect back
            // to where the users came from so they can attempt this process again.

            if(defined('CALLED_VIA_API')) {

                $results=   ['status' => 'error', 'details' => trans($response)];
                return Response::json($results);
            }
            else
            {
                return back()->withErrors(
                    ['email' => trans($response)]
                );
            }


        }else
        {


            if(defined('CALLED_VIA_API')) {

                $results=   ['status' => 'error', 'details' => $validator->errors()];
                return Response::json($results);
            }
            else
            {
                return redirect()->back()->withErrors($validator);
            }


        }



    }

    public function broker()
    {
        return Password::broker();
    }

}