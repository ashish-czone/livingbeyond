<?php

namespace App\Http\Controllers\Frontend\Beyond\Users;


use App\Http\Controllers\FrontendController;
use Beyond\Users\Models\User;
use Beyond\Users\Services\UserService;
use Beyond\Users\Services\ConfidantService;
use Beyond\Users\Services\ChildrenService;
use Czone\Core\Authorization\Models\UserRole;
use Czone\Subscriptions\Models\Subscription;
use Czone\Subscriptions\Services\SubscriptionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Beyond\Users\Requests\UserRequest;
use Illuminate\Support\Facades\Mail;


class UsersController extends FrontendController
{
    protected $_userService;
    protected $_confidantService;
    protected $_childrenService;
    protected $_subscriptionService;

    public function __construct(UserService $userService, ChildrenService $childrenService, ConfidantService $confidantService, SubscriptionService $subscriptionService)
    {
        parent::__construct();
        $this->_userService = $userService;
        $this->_confidantService = $confidantService;
        $this->_childrenService = $childrenService;
        $this->_subscriptionService =   $subscriptionService;
    }

    public function index(Request $request)
    {
        $user = $this->_userService->getExtendedInfoById(Auth::user()->id);
        $revisitIntervals    =   $this->_userService->getRevisitIntervals();
        return view("beyond.users.index", compact('user', 'revisitIntervals', 'response'));
    }

    public function optout()
    {
        $isActiveSubscriber =   $this->_subscriptionService->isActiveSubscriber(\Auth::id())? 1 : 0 ;
        return view('beyond.users.opt_out', compact('isActiveSubscriber'));
    }

    public function save_optout()
    {
        $user   =   User::findOrFail(\Auth::id());
        $user->optout   =   1;
        $user->save();

        Subscription::where('user_id', '=', \Auth::id())
                        ->whereRaw('expiring_at > now()')
                        ->update(['expiring_at' => date('Y-m-d H:i:s')]);

        UserRole::where('user_id', $user->id)->delete();

        Mail::send('beyond.users.optout_mail', ['user'=>$user], function($message) use($user){
            $message->to($user->email);
            $message->subject("YOU HAVE CLOSED YOUR LIVING BEYOND SUBSCRIPTION");
        });

        return response()->json(['success'=>1, 'message'=>'YOU HAVE SUCCESFULLY OPTED OUT!']);
    }

    public function store(UserRequest $request)
    {
        $user = $this->_userService->addPostSubscriptionInfo($request->toArray());
        //$user = $this->_userService->getExtendedInfoById($user->id);
        $redirectUrl = route('myProfile');
        return response()->json(['success' => 1, 'redirectUrl' => $redirectUrl]);
    }


}