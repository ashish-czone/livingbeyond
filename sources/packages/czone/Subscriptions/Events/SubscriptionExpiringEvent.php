<?php
namespace Czone\Subscriptions\Events;

use Czone\Core\Notifications\AbstractEvent;

class SubscriptionExpiringEvent extends AbstractEvent
{
    const ALIAS = 'subscription_expiring';
    const DATA_DURATION     = "duration";
    const DATA_USER_NAME    =   "user_name";
    const DATA_USER_EMAIL    =   "user_email";
    const DATA_USER_MOBILE    =   "user_mobile";
    const DATA_SUBSCRIPTION_EXPIRING_AT    =   "subscription_expiring_at";
    const DATA_SUBSCRIPTION_RENEW_URL   =   "subscription_renew_url";

    protected $_users;
    protected $_data;

    protected $_channels = ['mail', 'database', 'fcm'];

    public function __construct($users, array $data)
    {
        $this->_data = array_merge(['alias' => self::ALIAS], $data);
        $this->_users = $users;
    }

    public function getUsers(){
        return $this->_users;
    }

    public function getChannels(){
        return $this->_channels;
    }

    /**
     * @return mixed
     */
    public function getData()
    {
        return $this->_data;
    }

    public function setData($data)
    {
        return $this->_data = $data;
    }

    public function getAlias(){
        return self::ALIAS;
    }
}