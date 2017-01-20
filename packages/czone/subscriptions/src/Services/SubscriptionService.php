<?php
namespace Czone\Subscriptions\Services;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Orders\Models\Order;
use Czone\Subscriptions\Models\Subscription;
use Czone\Subscriptions\Models\SubscriptionType;

class SubscriptionService{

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

        return Subscription::select('subscriptions.subscription_id', 'subscriptions.user_id', 'subscriptions.subscription_type_id', 'subscriptions.starting_from', 'subscriptions.expiring_at', 'subscriptions.remarks', 'subscriptions.created_by', 'subscriptions.created_at', 'users.email', 'subscription_types.title')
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

        try{
            $subscription = Subscription::create($subscription);
            $subscription = $this->getSubscriptionById($subscription->subscription_id);
            $result = ['success' => 1, 'subscription' => $subscription];
        }catch (Exception $e){
            $result = ['success' => 0, 'message' => $e->getMessage()];
        }
        return $result;
    }

    public function canEditSubscription($user_id, $subscriptionId){

        return $this->_authorizationService->hasPermission($user_id, Subscription::PERMISSION_CAN_EDIT_SUBSCRIPTIONS);
    }

    public function editSubscription(int $subscriptionId, array $subscription){

        try{
            Subscription::where('subscription_id', $subscriptionId)
                ->update(['subscription_type_id' => $subscription['subscription_type_id'], 'user_id' => $subscription['user_id'], 'starting_from' => $subscription['starting_from'], 'expiring_at' => $subscription['expiring_at'], 'remarks' => $subscription['remarks']])
                ;
            $subscription = $this->getSubscriptionById($subscriptionId);
            $result = ['success' => 1, 'subscription' => $subscription];

        }catch (Exception $e){
            $result = ['success' => 0, 'message' => $e->getMessage()];
        }
        return $result;
    }

    public function canDeleteSubscription(int $user_id, int $subscriptionId){

        return $this->_authorizationService->hasPermission($user_id, Subscription::PERMISSION_CAN_DELETE_SUBSCRIPTIONS);
    }

    public function deleteSubscription(int $subscriptionId){

        try{
            $subscription = Subscription::findOrFail($subscriptionId);
            $subscription->delete();
            return ['success' => 1];
        }catch (Exception $e){
            $message = $e->getMessage();
            return ['success' => 0, 'message' => $message];
        }
    }

    public function activateSubscription(int $orderId, int $createdBy){

        try{
            $order = Order::findOrFail($orderId);
            $subscriptionType = SubscriptionType::findOrFail($order->subscription_type_id);

            $subscription = new Subscription();
            $subscription->subscription_type_id = $order->subscription_type_id;
            $subscription->user_id = $order->user_id;
            $subscription->starting_from = date('Y-m-d');
            $subscription->expiring_at = $this->calculateExpiringAt($subscriptionType);
            $subscription->remarks = '';
            $subscription->created_by = $createdBy;
            $subscription->save();

            return ['success' => 1, 'subscriptionType' => $subscriptionType];
        }catch (Exception $e){
            $message = $e->getMessage();
            return ['success' => 0, 'message' => $message];
        }
    }

    protected function calculateExpiringAt($data){

        $durationType = $data->duration_type;
        $duration = $data->duration;
        $expiringAt = '';

        switch (strtolower($durationType)) {
            case 'year':
                $expiringAt = date('Y-m-d', strtotime("$duration years"));
                break;
            case 'month':
                $expiringAt = date('Y-m-d', strtotime("$duration months"));
                break;
            case 'days':
                $expiringAt = date('Y-m-d', strtotime("$duration days"));
        }
        return $expiringAt;
    }
}