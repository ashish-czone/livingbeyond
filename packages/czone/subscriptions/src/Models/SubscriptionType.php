<?php

namespace Czone\Subscriptions\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionType extends Model
{
    protected $table = 'subscription_types';
    protected $primaryKey = 'subscription_type_id';

    const PERMISSION_CAN_VIEW_SUBSCRIPTION_TYPES = 'subscriptions.can_view_subscription_types';

}