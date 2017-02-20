<?php
namespace Czone\Core\Users\Events;

use Czone\Core\Notifications\AbstractEvent;

class SignUpEmailVerificationCodeEvent extends AbstractEvent
{

    /**
     * Users to whom birthday reminder to send
     * @var
     */
    protected $_users;

    const ALIAS = 'signup_email_verification';
    const DATA_VERIFICATION_LINK = "Event.verification_link";

    /**
     * Data related to birthday reminder
     * @var
     */
    protected $_data;

    /**
     * Channels birthday reminder to send
     * @var
     */
    protected $_channels = ['mail'];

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