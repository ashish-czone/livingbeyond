<?php

namespace Czone\Subscriptions\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $table = 'subscriptions';
    protected $primaryKey = 'subscription_id';

    const DATE_FORMAT   =   'Y-m-d';

    const PERMISSION_CAN_VIEW_SUBSCRIPTIONS = 'subscriptions.can_view_subscription';
    const PERMISSION_CAN_ADD_SUBSCRIPTIONS = 'subscriptions.can_add_subscription';
    const PERMISSION_CAN_EDIT_SUBSCRIPTIONS = 'subscriptions.can_edit_subscription';
    const PERMISSION_CAN_DELETE_SUBSCRIPTIONS = 'subscriptions.can_delete_subscription';

    protected $fillable = ['subscription_type_id', 'user_id', 'starting_from', 'expiring_at', 'remarks', 'MerchantRefNo', 'PaymentID', 'RequestID', 'TransactionID', 'paymentStatus', 'Amount', 'created_by'];

}