<?php
namespace Czone\Core\Users\Events;
use Czone\Core\Notifications\AbstractEvent;

class UserExpiredEvent extends AbstractEvent
{

    /**
     * Users who did not login during the specified time
     * @var
     */
    protected $_users;

    const ALIAS = 'user_expired';
    const DATA_DURATION =   'duration';
    const DATA_USER_NAME    =   'user_name';


    /**
     * Duration since when the users did not login
     * @var
     */
    protected $_data;

    /**
     * Channels notification to send
     * @var
     */
    protected $_channels = ['sms','mail', 'database', 'fcm'];

    protected $_templates = [
        'log' => '{User:name} not logged in for the last {Event.duration} days'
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

        ];
    }

    public function getAlias(){
        return $this->_data['alias'];
    }


}