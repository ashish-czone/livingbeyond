<?php

namespace Czone\Users\Controllers\Admin;
use App\Http\Controllers\Controller;
use Request;
use Czone\Users\Models\User;
use Validator;
use Response;
use Auth;
use Redirect;
use DB;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{

    public $validationLoginRules = [

        'email' => 'required|email',
        'password'  => 'required|min:5',
    ];

    public $validationLoginMessages = [

        'email.required' => "Please enter 'Email'.",
        'password.required' => "Please enter 'Password'.",
    ];

    public function index()
    {
        return view('users::admin.login');
    }

    public function login()
    {
        $request = Request::all();
        $results = [];
        $validator = Validator::make($request, $this->validationLoginRules, $this->validationLoginMessages);
        if ($validator->passes()) {

            $email = $request['email'];
            $adminUser = DB::table('authorization_user_role AS AUR')
                ->select('U.email')
                ->leftJoin('users AS U', 'U.id', '=', 'AUR.user_id')
                ->leftJoin('authorization_role AS AR', 'AR.role_id', '=', 'AUR.role_id')
                ->where('AR.alias', '=', 'admin')
                ->where('U.email', '=', $email)
                ->first();
            if(@$adminUser)
            {
                $user = new User();
                if ($user->login($request)) {
                    Session::put('Admin', true);
                    $redirect_url = route('dashboard');
                    $results = ['status' => 'success', 'redirect_url' => $redirect_url];

                }
                else
                {
                    $results = ['status' => 'error', 'details' => ["Invalid 'Password'."]];
                }
            }
            else
            {
                $results = ['status' => 'error', 'details' => ["Invalid 'Email'."]];

            }



        }
        else
        {
            $results = ['status' => 'error', 'details' => $validator->errors()->all()];

        }

        return Response::json($results);

    }
    public function logout()
    {
       // dd('dd  ');
        Session::flush();
        Auth::logout();
        return redirect()->route('admin.login');

    }



}