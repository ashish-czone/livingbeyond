<?php

namespace Czone\Orders\Models;

use Czone\Payments\PayableInterface;
use Czone\Users\Models\User;
use Illuminate\Database\Eloquent\Model;

class Order extends Model implements PayableInterface
{

    protected $table = 'orders';
    protected $primaryKey = 'order_id';

    protected $fillable = ['user_id', 'description', 'amount', 'subscription_type_id'];

    public static $validationRules = [

        'subscription_type_id' => 'required'
    ];

    public static $validationMessages = [

        'subscription_type_id.required' => "Please enter 'Subscription'.",
    ];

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
        return "{$this->title} Membership for {$this->duration} {$this->duration_type}";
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