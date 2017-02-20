<?php

namespace Czone\Ecommerce\Orders\Models;

use Czone\Ecommerce\Payments\PayableInterface;
use Czone\Core\Users\Models\User;
use Illuminate\Database\Eloquent\Model;

class Order extends Model implements PayableInterface
{

    protected $table = 'orders';
    protected $primaryKey = 'order_id';

    //protected $fillable = ['user_id', 'description', 'amount', 'subscription_type_id'];

    protected $guarded = [];

    public function getOrderId()
    {
        return $this->order_id;
    }

    public function getAmount()
    {
        return $this->amount;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getCustomerEmail()
    {
        return User::select('users.email')
            ->join('orders', 'orders.user_id', '=', 'users.id')
            ->where('orders.order_id', $this->order_id)
            ->value('email')
            ;
    }
}