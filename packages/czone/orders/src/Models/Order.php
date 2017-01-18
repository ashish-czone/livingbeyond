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
        // TODO: Implement getDescription() method.
    }

    public function getCustomerEmail()
    {
        // TODO: Implement getCustomerEmail() method.
    }
}