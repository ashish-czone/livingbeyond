<?php

namespace Beyond\UserDetails\Controllers;

use App\Http\Controllers\Controller;
use Beyond\UserDetails\Services\UserDetailService;
use Illuminate\Support\Facades\Auth;


class UserDetailsController extends Controller
{
    protected $_userDetailsService;

    public function __construct(UserDetailService $userDetailsService)
    {
        $this->_userDetailsService = $userDetailsService;
    }

    public function index()
    {
        //$user = $this->_userDetailsService->getUserDetailsById(Auth::user()->id);
        //dd($user);
        //return view("userDetails::index", compact('user'));
        return view("userDetails::index");
    }
}