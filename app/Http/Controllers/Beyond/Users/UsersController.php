<?php

namespace App\Http\Controllers\Beyond\Users;


use App\Http\Controllers\Controller;
use Beyond\Users\Services\UserService;
use Beyond\Users\Services\ConfidantService;
use Beyond\Users\Services\ChildrenService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Beyond\Users\Requests\UserRequest;



class UsersController extends Controller
{
    protected $_userService;
    protected $_confidantService;
    protected $_childrenService;

    public function __construct(UserService $userService, ChildrenService $childrenService, ConfidantService $confidantService)
    {
        $this->_userService = $userService;
        $this->_confidantService = $confidantService;
        $this->_childrenService = $childrenService;
    }

    public function index()
    {
        $user = $this->_userService->getExtendedInfoById(Auth::user()->id);
        return view("beyond.users.index",compact('user'));
    }

    public function store(UserRequest $request)
    {
        $user = $this->_userService->addPostSubscriptionInfo($request);
        $user = $this->_userService->getExtendedInfoById($user->id);
        return response()->json(['success' => 1, 'user' => $user]);
    }

    public function edit()
    {

    }

    public function update()
    {

    }

    public function delete(Request $request)
    {
        if(isset($request['delete']))
        {
            switch($request['delete'])
            {
                case 'child':
                    $this->_childrenService->deleteChild($request);
                    break;
                case 'confidant':
                    $this->_confidantService->deleteConfidant($request);
                    break;
            }
            return response()->json(['success' => 1]);
        }
        return response()->json(['success' => 0]);
    }
}