<?php
namespace Czone\Subscriptions\Events;

use Czone\Core\Notifications\AbstractEvent;

class SubscriptionActivatedEvent extends AbstractEvent
{
    const ALIAS = 'subscription_activated';
    const DATA_DURATION_TYPE = "Event.duration_type";
    const DATA_DURATION = "Event.duration";
    const DATA_ATTACHMENT = "Event.attachment";
    const DATA_ATTACHMENT_NAME = "Event.attachment.name";
    const DATA_CC_ADMIN =   "cc";
    const DATA_SUBSCRIPTION_EXPIRE    =   'subscription_expire';
    const DATA_SUBSCRIPTION_ACTIVATION    =   'subscription_activation';
    const DATA_SUBSCRIBER_ID            = 'subscriber_id';
    const DATA_TNC_URL              =   'tnc_url';
    const DATA_FAQ_URL        =   'faq_url';
    const DATA_INVOICE_NO       =   'invoice_no';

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