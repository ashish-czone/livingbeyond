<?php
namespace Czone\Core\Users\Events;
use Czone\Core\Notifications\AbstractEvent;

class NotLoggedInEvent extends AbstractEvent
{

    /**
     * Users who did not login during the specified time
     * @var
     */
    protected $_users;

    const DATA_DURATION = "Event.duration";
    const DATA_USER_NAME    =   'user_name';
    const DATA_SCHEDULED_LOGIN_DATE =   'scheduled_login_date';
    const DATA_EPILOGUE_DATE    =   'epilogue_date';
    const DATA_OPTOUT_LINK      =   'optout_link';

    const ALIAS = 'not_logged_in';

    /**
     * Duration since when the users did not login
     * @var
     */
    protected $_data;

    /**
     * Channels notification to send
     * @var
     */
    protected $_channels = ['database', 'fcm'];

    protected $_templates = [
        'log' => '{User:name} not logged in for the last {Event.duration} days'
    ];


    public function __construct($users, array $data)
    {
        $this->_data = array_merge(['alias' => self::ALIAS, 'channels' => $this->_channels], $data);
        $this->_users = $users;
    }

    public function getUsers(){
        return $this->_users;
    }


    public function getChannels(){
        return $this->_data['channels'];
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
            self::DATA_USER_NAME
        ];
    }

    public function getAlias(){
        return $this->_data['alias'];
    }


}