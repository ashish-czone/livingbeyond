<?php

namespace Czone\Users\Controllers\Admin;
use App\Http\Controllers\Controller;
use Czone\Users\Services\UserService;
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

    protected $_userService;

    public $validationLoginRules = [

        'email' => 'required|email',
        'password'  => 'required|min:5',
    ];

    public $validationLoginMessages = [

        'email.required' => "Please enter 'Email'.",
        'password.required' => "Please enter 'Password'.",
    ];

    public function __construct(UserService $userService){

        $this->_userService = $userService;
    }

    public function index()
    {
        return view('users::admin.login');
    }

    public function login()
    {
        $request = Request::all();
        $validator = Validator::make($request, $this->validationLoginRules, $this->validationLoginMessages);
        if ($validator->passes()) {

            $response = $this->_userService->adminLogin($request);
            if($response['success']){
                Session::put('Admin', true);
            }
        } else {
            $response = ['success' => 0, 'details' => $validator->errors()->all()];
        }

        return Response::json($response);

    }
    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect()->route('admin.login');

    }



}