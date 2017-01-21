<?php
namespace Czone\Subscriptions\Services;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Orders\Models\Order;
use Czone\Subscriptions\Events\SubscriptionActivatedEvent;
use Czone\Subscriptions\Models\Subscription;
use Czone\Subscriptions\Models\SubscriptionType;
use Illuminate\Support\Facades\App;

class SubscriptionService{

    const DURATION_TYPE_YEAR = 'Y';
    const DURATION_TYPE_MONTH = 'M';
    const DURATION_TYPE_DAY = 'D';


    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function canViewSubscriptions(int $user_id){

        return $this->_authorizationService->hasPermission($user_id, Subscription::PERMISSION_CAN_VIEW_SUBSCRIPTIONS);
    }

    public function getSubscriptions(array $criteria = []){

        $query = Subscription::select('subscriptions.subscription_id', 'subscriptions.starting_from', 'subscriptions.expiring_at', 'subscriptions.remarks', 'subscriptions.created_by', 'subscriptions.created_at', 'users.email', 'subscription_types.title')
            ->join('users', 'users.id', '=', 'subscriptions.user_id')
            ->join('subscription_types', 'subscription_types.subscription_type_id', '=', 'subscriptions.subscription_type_id')
        ;

        $result = $query->get();

        return $result;
    }

    public function getSubscriptionById(int $subscriptionId){

        return Subscription::select('subscriptions.subscription_id', 'subscriptions.user_id', 'subscriptions.subscription_type_id', 'subscriptions.starting_from', 'subscriptions.expiring_at', 'subscriptions.remarks', 'subscriptions.created_by', 'subscriptions.created_at', 'users.email', 'subscription_types.title', 'subscription_types.duration_type', 'subscription_types.duration', 'subscription_types.amount')
            ->join('users', 'users.id', '=', 'subscriptions.user_id')
            ->join('subscription_types', 'subscription_types.subscription_type_id', '=', 'subscriptions.subscription_type_id')
            ->where('subscriptions.subscription_id', $subscriptionId)
            ->first()
        ;

    }

    public function getSubscriptionsExpiringWithin($days){

    }

    public function canAddSubscription(int $user_id){

        return $this->_authorizationService->hasPermission($user_id, Subscription::PERMISSION_CAN_ADD_SUBSCRIPTIONS);
    }

    public function addSubscription(array $subscription){

        $subscriptionObj = new Subscription();
        return $subscriptionObj->save($subscription);
    }

    public function canEditSubscription($user_id){

        return $this->_authorizationService->hasPermission($user_id, Subscription::PERMISSION_CAN_EDIT_SUBSCRIPTIONS);
    }

    public function editSubscription(int $subscriptionId, array $subscription){

        $subscriptionObj = Subscription::findOrFail($subscriptionId);
        $subscriptionObj->update($subscription);
        return $subscriptionObj;
    }

    public function canDeleteSubscription(int $user_id, int $subscriptionId){

        return $this->_authorizationService->hasPermission($user_id, Subscription::PERMISSION_CAN_DELETE_SUBSCRIPTIONS);
    }

    public function deleteSubscription(int $subscriptionId){

        $subscription = Subscription::findOrFail($subscriptionId);
        $subscription->delete();
    }

    public function activateSubscription(int $orderId, $user){

        $order = Order::findOrFail($orderId);


        $subscription = new Subscription();
        $subscription->subscription_type_id = $order->subscription_type_id;
        $subscription->user_id = $order->user_id;
        $subscription->starting_from = date('Y-m-d');
        $subscription->expiring_at = $this->calculateExpiringAt($order->subscription_type_id);
        $subscription->remarks = '';
        $subscription->created_by = $user->id;
        $subscription->save();

        $subscription = $this->getSubscriptionById($subscription->subscription_id);

        $file = $this->createInvoice($order->user_id, $subscription);

        event(new SubscriptionActivatedEvent($user, [
            SubscriptionActivatedEvent::DATA_DURATION_TYPE => $subscription->duration_type,
            SubscriptionActivatedEvent::DATA_DURATION => $subscription->duration,
            SubscriptionActivatedEvent::DATA_ATTACHMENT => $file,
            SubscriptionActivatedEvent::DATA_ATTACHMENT_NAME => 'invoice.pdf'
        ]));

        return $subscription;
    }

    public function getDurationTypeOptions(){
        return [
            self::DURATION_TYPE_YEAR => 'Years',
            self::DURATION_TYPE_MONTH => 'Months',
            self::DURATION_TYPE_DAY => 'Days'
        ];
    }

    protected function calculateExpiringAt($subscription_type_id){
        $subscriptionType = SubscriptionType::findOrFail($subscription_type_id);
        $durationType = $subscriptionType->duration_type;
        $duration = $subscriptionType->duration;
        $expiringAt = '';

        switch ($durationType) {
            case self::DURATION_TYPE_YEAR:
                $expiringAt = date('Y-m-d', strtotime("$duration years"));
                break;
            case self::DURATION_TYPE_MONTH:
                $expiringAt = date('Y-m-d', strtotime("$duration months"));
                break;
            case self::DURATION_TYPE_DAY:
                $expiringAt = date('Y-m-d', strtotime("$duration days"));
        }
        return $expiringAt;
    }

    protected function createInvoice($userId, $data){

        $path = storage_path('packages/czone/orders/src/public/invoices/');
        $file = $path . 'subscription_activated_' . $userId . '.pdf';

        $pdf = App::make('dompdf.wrapper');
        //$pdf->loadHTML('<h1>Test</h1>')
        $pdf->loadView('orders::invoice', $data)
            ->setPaper('a4', 'landscape')
            ->save($file)
        ;

        return $file;
    }
}