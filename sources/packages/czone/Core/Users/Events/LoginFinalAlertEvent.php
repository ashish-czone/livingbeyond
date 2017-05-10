<?php
namespace Czone\Core\Users\Events;
use Czone\Core\Notifications\AbstractEvent;

class LoginFinalAlertEvent extends AbstractEvent
{

    /**
     * Users who did not login during the specified time
     * @var
     */
    protected $_users;

    const ALIAS = 'login_final_alert';
    const DATA_DURATION =   'duration';
    const DATA_USER_NAME    =   'user_name';
    const DATA_USER_MOBILE  =   'user_mobile';
    const DATA_USER_EMAIL   =   'user_email';

    /**
     * Duration since when the users did not login
     * @var
     */
    protected $_data;

    /**
     * Channels notification to send
     * @var
     */
    protected $_channels = ['sms', 'mail', 'database'];

    protected $_templates = [
        'log' => '{user_name}[mob: {user_mobile}] not logged in for the last {duration} days, Now Considered As Dead.'
    ];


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

    public function getDataKeys(){
        return [
            self::DATA_DURATION,
            self::DATA_USER_NAME,
            self::DATA_USER_MOBILE,
            self::DATA_USER_EMAIL
        ];
    }

    public function getAlias(){
        return self::ALIAS;
    }


}