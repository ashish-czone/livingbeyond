<?php

namespace Czone\Sales\Orders\Models;

use Czone\Sales\Payments\PayableInterface;
use Czone\Core\Users\Models\User;
use Illuminate\Database\Eloquent\Model;

class Order extends \Eloquent implements PayableInterface
{

    protected $table = 'orders';
    protected $primaryKey = 'order_id';

    //protected $fillable = ['MerchantRefNo', 'PaymentID', 'RequestID', 'TransactionID', 'paymentStatus'];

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