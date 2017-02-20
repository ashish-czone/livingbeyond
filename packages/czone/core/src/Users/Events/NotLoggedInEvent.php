<?php
namespace Czone\Core\Users\Events;
use Czone\Core\Notifications\AbstractEvent;

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 27/12/16
 * Time: 11:48 AM
 */
class NotLoggedInEvent extends AbstractEvent
{

    /**
     * Users who did not login during the specified time
     * @var
     */
    protected $_users;

    const DATA_DURATION = "Event.duration";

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
    protected $_channels = ['nexmo', 'database'];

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
            self::DATA_DURATION
        ];
    }

    public function getAlias(){
        return self::ALIAS;
    }


}