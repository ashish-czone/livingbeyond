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

    /**
     * @return mixed
     */
    public function getData()
    {
        return $this->_data;
    }
}