<?php

namespace Czone\Subscriptions\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionType extends Model
{
    protected $table = 'subscription_types';
    protected $primaryKey = 'subscription_type_id';

    const PERMISSION_CAN_VIEW_SUBSCRIPTION_TYPES = 'subscriptions.can_view_subscription_types';
    const PERMISSION_CAN_ADD_SUBSCRIPTION_TYPES = 'subscriptions.can_add_subscription_types';
    const PERMISSION_CAN_EDIT_SUBSCRIPTION_TYPES = 'subscriptions.can_edit_subscription_types';
    const PERMISSION_CAN_DELETE_SUBSCRIPTION_TYPES = 'subscriptions.can_delete_subscription_types';

    protected $fillable = ['title', 'description', 'duration_type', 'duration', 'amount', 'created_by'];

    protected $appends = ['create_url', 'edit_url', 'save_url', 'delete_url', 'update_url'];

    public static $validationRules = [

        'title' => 'required|unique:subscription_types',
        'duration_type' => 'required',
        'duration' => 'required'

    ];

    public static $validationMessages = [

        'title.required' => "Please enter 'Title'.",
        'duration_type.required' => "Please enter 'Duration Type'.",
        'duration.required' => "Please enter 'Duration'.",

    ];

    public function getDeleteUrlAttribute(){
        return route('admin.subscriptionType.delete', $this->subscription_type_id);
    }

    public function getEditUrlAttribute(){
        return route('admin.subscriptionType.edit', $this->subscription_type_id);
    }

    public function getSaveUrlAttribute(){
        return route('admin.subscriptionType.store');
    }

    public function getCreateUrlAttribute(){
        return route('admin.subscriptionType.create');
    }

    public function getUpdateUrlAttribute(){
        return route('admin.subscriptionType.store', ['subscription_type_id' => $this->subscription_type_id, 'XDEBUG_SESSION_START' => 1]);
    }

}