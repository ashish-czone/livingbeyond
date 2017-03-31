<?php

namespace Beyond\Documents\Events;
use Czone\Core\Notifications\AbstractEvent;


class DocumentShareEvent extends AbstractEvent
{
    protected $_users;
    protected $_channels=['mail', 'database'];
    protected $_data;
    const  ALIAS = 'document_shared';

    public function __construct($users, array $data)
    {
        $this->_users=$users;
        $this->_data=array_merge(['alias'=>self::ALIAS],$data);
    }

    public function getUsers()
    {
        return $this->_users;
    }

    public function getChannels()
    {
        return $this->_channels;
    }

    public function getData()
    {
        return $this->_data;
    }

    public function setData($data)
    {
        $this->_data=$data;
    }

    public function getAlias()
    {
        return self::ALIAS;
    }

}