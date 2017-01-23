<?php

namespace Czone\Subscriptions\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $table = 'subscriptions';
    protected $primaryKey = 'subscription_id';

    const PERMISSION_CAN_VIEW_SUBSCRIPTIONS = 'subscriptions.can_view_subscription';
    const PERMISSION_CAN_ADD_SUBSCRIPTIONS = 'subscriptions.can_add_subscription';
    const PERMISSION_CAN_EDIT_SUBSCRIPTIONS = 'subscriptions.can_edit_subscription';
    const PERMISSION_CAN_DELETE_SUBSCRIPTIONS = 'subscriptions.can_delete_subscription';

    protected $fillable = ['subscription_type_id', 'user_id', 'starting_from', 'expiring_at', 'remarks', 'created_by'];

    protected $appends = ['create_url', 'edit_url', 'save_url', 'delete_url', 'update_url'];

    public static $validationRules = [

        'starting_from' => 'required',
        'expiring_at' => 'required'

    ];

    public static $validationMessages = [

        'starting_from.required' => "Please enter 'Starting from'.",
        'expiring_at.required' => "Please enter 'Expiring at'.",

    ];

    public function getDeleteUrlAttribute(){
        return route('admin.subscription.delete', $this->subscription_id);
    }

    public function getEditUrlAttribute(){
        return route('admin.subscription.edit', ['subscription_id' => $this->subscription_id, 'XDEBUG_SESSION_START' => 1]);
    }

    public function getSaveUrlAttribute(){
        return route('admin.subscription.store');
    }

    public function getCreateUrlAttribute(){
        return route('admin.subscription.create');
    }

    public function getUpdateUrlAttribute(){
        return route('admin.subscription.store', ['subscription_id' => $this->subscription_id, 'XDEBUG_SESSION_START' => 1]);
    }
}