<?php

namespace Czone\Notifications;

abstract class AbstractNotificationEvent implements NotificationEventInterface
{

    protected $_name;

    /**
     * @return mixed
     */
    public function getName()
    {
        return $this->_name;
    }

    /**
     * @param mixed $name
     */
    public function setName($name)
    {
        $this->_name = $name;
    }




}