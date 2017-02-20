<?php

namespace Czone\Subscriptions\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionType extends Model
{
    protected $table = 'subscription_types';
    protected $primaryKey = 'subscription_type_id';

    const PERMISSION_CAN_VIEW_SUBSCRIPTION_TYPES = 'subscriptions.can_view_subscription_type';
    const PERMISSION_CAN_ADD_SUBSCRIPTION_TYPES = 'subscriptions.can_add_subscription_type';
    const PERMISSION_CAN_EDIT_SUBSCRIPTION_TYPES = 'subscriptions.can_edit_subscription_type';
    const PERMISSION_CAN_DELETE_SUBSCRIPTION_TYPES = 'subscriptions.can_delete_subscription_type';

    protected $fillable = ['title', 'description', 'duration_type', 'duration', 'amount', 'created_by'];


}