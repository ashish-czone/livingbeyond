<?php
namespace Czone\Subscriptions\Events;

use Czone\Core\Notifications\AbstractEvent;

class SubscriptionActivationErrorEvent extends AbstractEvent
{
    const ALIAS = 'subscription_activation_error';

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