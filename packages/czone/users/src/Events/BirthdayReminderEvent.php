<?php
namespace Czone\Users\Events;

use Czone\Notifications\AbstractEvent;

class BirthdayReminderEvent extends AbstractEvent
{

    /**
     * Users to whom birthday reminder to send
     * @var
     */
    protected $_users;

    const ALIAS = 'birthday_reminder';

    /**
     * Data related to birthday reminder
     * @var
     */
    protected $_data;

    /**
     * Channels birthday reminder to send
     * @var
     */
    protected $_channels = ['nexmo', 'database'];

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