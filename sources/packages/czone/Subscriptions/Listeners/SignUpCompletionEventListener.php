<?php

    namespace Czone\Subscriptions\Listeners;
    use Czone\Core\Users\Events\SignUpCompletionEvent;
    use Czone\Subscriptions\Models\Subscription;
    use Czone\Subscriptions\Models\SubscriptionType;
    use Czone\Subscriptions\Services\SubscriptionService;
    use Czone\Subscriptions\Services\SubscriptionTypeService;

    class SignUpCompletionEventListener
    {
        protected $_subscriptionService;
        protected $_subscriptionTypeService;

        public function __construct(SubscriptionService $subscriptionService, SubscriptionTypeService $subscriptionTypeService)
        {
            $this->_subscriptionService =   $subscriptionService;
            $this->_subscriptionTypeService =   $subscriptionTypeService;
        }

        public function handle(SignUpCompletionEvent $event)
        {
            $user = $event->getUsers();
            $subscriptionType   =   SubscriptionType::where('trial', '=', 0)->firstOrFail();
            $this->_subscriptionService->grantSubscription($subscriptionType->subscription_type_id, $user);
        }
    }