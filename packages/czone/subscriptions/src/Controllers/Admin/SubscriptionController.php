<?php

namespace Czone\Subscriptions\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Subscriptions\Services\SubscriptionService;
use Illuminate\Auth\Access\AuthorizationException;

class SubscriptionController extends Controller
{
    protected $_subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->_subscriptionService = $subscriptionService;
    }


    public function showTypes()
    {
        $user_id = \Auth::id();
        if($this->_subscriptionService->canViewSubscriptionTypes($user_id)){
            $subscription_types = $this->_ticketService->getTickets([]);
            return view('subscriptions::admin.index', compact('subscription_types'));
        }else{
            throw new AuthorizationException('You are not authorized');
        }
    }

}