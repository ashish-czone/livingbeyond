<?php

namespace Czone\Orders\Models;

use Czone\Payments\PayableInterface;
use Illuminate\Database\Eloquent\Model;

class Order extends Model implements PayableInterface
{

    public function getOrderId()
    {
        // TODO: Implement getOrderId() method.
    }

    public function getAmount()
    {
        // TODO: Implement getAmount() method.
    }

    public function getDescription()
    {
        return "{$this->title} Membership for {$this->duration} {$this->duration_type}";
    }

    public function getCustomerEmail()
    {
        // TODO: Implement getCustomerEmail() method.
    }
}