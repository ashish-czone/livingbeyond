<?php

namespace Czone\Subscriptions\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends \Eloquent
{
    protected $table = 'subscriptions';
    protected $primaryKey = 'subscription_id';

    const DATE_FORMAT   =   'Y-m-d 23:59:59';

    const PERMISSION_CAN_VIEW_SUBSCRIPTIONS = 'subscriptions.can_view_subscription';
    const PERMISSION_CAN_ADD_SUBSCRIPTIONS = 'subscriptions.can_add_subscription';
    const PERMISSION_CAN_EDIT_SUBSCRIPTIONS = 'subscriptions.can_edit_subscription';
    const PERMISSION_CAN_DELETE_SUBSCRIPTIONS = 'subscriptions.can_delete_subscription';

    protected $fillable = ['subscription_type_id', 'user_id', 'starting_from', 'expiring_at', 'remarks', 'created_by'];
}