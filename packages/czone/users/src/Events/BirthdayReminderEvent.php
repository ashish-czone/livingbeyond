<?php
namespace Czone\Users\Events;

class BirthdayReminderEvent
{

    /**
     * Users to whom birthday reminder to send
     * @var
     */
    protected $_users;

    /**
     * Data related to birthday reminder
     * @var
     */
    protected $_data;

    /**
     * Channels birthday reminder to send
     * @var
     */
    protected $_channels = ['sms', 'email'];

    /**
     * Placeholders used in the template
     * @var
     */
    protected $_placeholders = [];

    protected $alias = 'birthday_reminder';


    public function __construct($users, array $data)
    {
        $this->_data = $data;
        $this->_users = $users;
    }

    public function getUsers(){
        return $this->_users;
    }

    public function setTemplate($alias){
        $this->_data['template'] = $alias;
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

    public function getAlias()
    {
        return $this->alias;
    }
}