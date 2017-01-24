<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('subscriptions', ['as' => 'subscriptions.create', 'uses' => 'SubscriptionTypeController@index']);

        Route::post('subscriptions', ['as' => 'order.store', 'uses' => 'SubscriptionTypeController@store']);

    });

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
        Route::get('subscription-types', ['as' => 'admin.subscriptionType.index', 'uses' => 'Admin\SubscriptionTypeController@showTypes', 'middleware' => 'can:view,'.\Czone\Subscriptions\Models\SubscriptionType::class]);
        Route::get('subscription-type/create', ['as' => 'admin.subscriptionType.create', 'uses' => 'Admin\SubscriptionTypeController@create', 'middleware' => 'can:add,'.\Czone\Subscriptions\Models\SubscriptionType::class]);
        Route::post('subscription-type/create/{subscription_type_id?}', ['as' => 'admin.subscriptionType.store', 'uses' => 'Admin\SubscriptionTypeController@store', 'middleware' => 'can:add,'.\Czone\Subscriptions\Models\SubscriptionType::class.',subscription_type_id']);
        Route::post('subscription-type/delete/{subscription_type_id}', ['as' => 'admin.subscriptionType.delete', 'uses' => 'Admin\SubscriptionTypeController@destroy', 'middleware' => 'can:delete,'.\Czone\Subscriptions\Models\SubscriptionType::class.',subscription_type_id']);
        Route::get('subscription-type/{subscription_type_id}/edit', ['as' => 'admin.subscriptionType.edit', 'uses' => 'Admin\SubscriptionTypeController@edit', 'middleware' => 'can:edit,'.\Czone\Subscriptions\Models\SubscriptionType::class.',subscription_type_id']);

        Route::get('subscriptions', ['as' => 'admin.subscription.index', 'uses' => 'Admin\SubscriptionController@index', 'middleware' => 'can:view,'.\Czone\Subscriptions\Models\Subscription::class]);
        Route::get('subscription/create', ['as' => 'admin.subscription.create', 'uses' => 'Admin\SubscriptionController@create', 'middleware' => 'can:add,'.\Czone\Subscriptions\Models\Subscription::class]);
        Route::post('subscription/create/{subscription_id?}', ['as' => 'admin.subscription.store', 'uses' => 'Admin\SubscriptionController@store', 'middleware' => 'can:add,'.\Czone\Subscriptions\Models\Subscription::class.',subscription_id']);
        Route::post('subscription/delete/{subscription_id}', ['as' => 'admin.subscription.delete', 'uses' => 'Admin\SubscriptionController@destroy', 'middleware' => 'can:delete,'.\Czone\Subscriptions\Models\Subscription::class.',subscription_id']);
        Route::get('subscription/{subscription_id}/edit', ['as' => 'admin.subscription.edit', 'uses' => 'Admin\SubscriptionController@edit', 'middleware' => 'can:edit,'.\Czone\Subscriptions\Models\Subscription::class.',subscription_id']);

    });

});