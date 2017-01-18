<?php

namespace Czone\Subscriptions\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Subscriptions\Services\SubscriptionService;

class SubscriptionController extends Controller
{

    protected $_subscriptionService;

    public function __construct(SubscriptionService $subscriptionService){

        $this->_subscriptionService = $subscriptionService;
    }
}