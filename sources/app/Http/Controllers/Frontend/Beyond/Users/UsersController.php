<?php

namespace App\Http\Controllers\Frontend\Beyond\Users;


use App\Http\Controllers\FrontendController;
use Beyond\Users\Models\User;
use Beyond\Users\Services\UserService;
use Beyond\Users\Services\ConfidantService;
use Beyond\Users\Services\ChildrenService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Beyond\Users\Requests\UserRequest;



class UsersController extends FrontendController
{
    protected $_userService;
    protected $_confidantService;
    protected $_childrenService;

    public function __construct(UserService $userService, ChildrenService $childrenService, ConfidantService $confidantService)
    {
        parent::__construct();
        $this->_userService = $userService;
        $this->_confidantService = $confidantService;
        $this->_childrenService = $childrenService;
    }

    public function index(Request $request)
    {
        $response = $request->all();
        var_dump($response);
        $user = $this->_userService->getExtendedInfoById(Auth::user()->id);
        $revisitIntervals    =   $this->_userService->getRevisitIntervals();
        return view("beyond.users.index", compact('user', 'revisitIntervals', 'response'));
    }

    public function optout()
    {
        return view('beyond.users.opt_out');
    }

    public function save_optout()
    {
        $user   =   User::findOrFail(\Auth::id());
        $user->optout   =   1;
        $user->save();
        return response()->json(['success'=>1, 'message'=>'YOU HAVE SUCCESFULLY OPTED OUT!']);
    }

    public function store(UserRequest $request)
    {
        $user = $this->_userService->addPostSubscriptionInfo($request->toArray());
        //$user = $this->_userService->getExtendedInfoById($user->id);
        $redirectUrl = route('myProfile');
        return response()->json(['success' => 1, 'redirectUrl' => $redirectUrl]);
    }

    /*public function delete(Request $request)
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
    }*/
}