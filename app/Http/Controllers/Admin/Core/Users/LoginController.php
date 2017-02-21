<?php

namespace App\Http\Controllers\Admin\Core\Users;
use App\Http\Controllers\AdminController;
use Czone\Core\Users\Requests\LoginRequest;
use Czone\Core\Users\Services\UserService;
use Request;
use Czone\Core\Users\Models\User;
use Validator;
use Response;
use Auth;
use Redirect;
use DB;
use Illuminate\Support\Facades\Session;

class LoginController extends AdminController
{

    protected $_userService;

    public function __construct(UserService $userService){

        parent::__construct();
        $this->_userService = $userService;
    }

    public function index()
    {
        return view('core.users.login');
    }

    public function login(LoginRequest $loginRequest)
    {
        $request = Request::all();
        $response = $this->_userService->adminLogin($request);
        if($response['success']){
            Session::put('Admin', true);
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