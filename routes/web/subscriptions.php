<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('subscription', ['as' => 'subscriptions.create', 'uses' => 'Subscriptions\SubscriptionTypeController@index']);

        Route::post('subscription', ['as' => 'order.store', 'uses' => 'Subscriptions\SubscriptionTypeController@store']);

    });

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {

        Route::get('subscription-types', ['as' => 'admin.subscriptionType.index', 'uses' => 'Subscriptions\Admin\SubscriptionTypeController@showTypes', 'middleware' => 'can:view,'.\Czone\Subscriptions\Models\SubscriptionType::class]);
        Route::get('subscription-type/create', ['as' => 'admin.subscriptionType.create', 'uses' => 'Subscriptions\Admin\SubscriptionTypeController@create', 'middleware' => 'can:add,'.\Czone\Subscriptions\Models\SubscriptionType::class]);
        Route::post('subscription-type/store', ['as' => 'admin.subscriptionType.store', 'uses' => 'Subscriptions\Admin\SubscriptionTypeController@store', 'middleware' => 'can:add,'.\Czone\Subscriptions\Models\SubscriptionType::class]);
        Route::post('subscription-type/delete/{subscriptionType}', ['as' => 'admin.subscriptionType.delete', 'uses' => 'Subscriptions\Admin\SubscriptionTypeController@destroy', 'middleware' => 'can:delete,'.\Czone\Subscriptions\Models\SubscriptionType::class]);
        Route::get('subscription-type/{subscriptionType}/edit', ['as' => 'admin.subscriptionType.edit', 'uses' => 'Subscriptions\Admin\SubscriptionTypeController@edit', 'middleware' => 'can:edit,'.\Czone\Subscriptions\Models\SubscriptionType::class]);
        Route::post('subscription-type/update/{subscriptionType}', ['as' => 'admin.subscriptionType.update', 'uses' => 'Subscriptions\Admin\SubscriptionTypeController@update', 'middleware' => 'can:edit,'.\Czone\Subscriptions\Models\SubscriptionType::class]);


        Route::get('subscriptions', ['as' => 'admin.subscription.index', 'uses' => 'Subscriptions\Admin\SubscriptionController@index', 'middleware' => 'can:view,'.\Czone\Subscriptions\Models\Subscription::class]);
        Route::get('subscription/create', ['as' => 'admin.subscription.create', 'uses' => 'Subscriptions\Admin\SubscriptionController@create', 'middleware' => 'can:add,'.\Czone\Subscriptions\Models\Subscription::class]);
        Route::post('subscription/store', ['as' => 'admin.subscription.store', 'uses' => 'Subscriptions\Admin\SubscriptionController@store', 'middleware' => 'can:add,'.\Czone\Subscriptions\Models\Subscription::class]);
        Route::post('subscription/delete/{subscription}', ['as' => 'admin.subscription.delete', 'uses' => 'Subscriptions\Admin\SubscriptionController@destroy', 'middleware' => 'can:delete,'.\Czone\Subscriptions\Models\Subscription::class.',subscription']);
        Route::get('subscription/{subscription}/edit', ['as' => 'admin.subscription.edit', 'uses' => 'Subscriptions\Admin\SubscriptionController@edit', 'middleware' => 'can:edit,'.\Czone\Subscriptions\Models\Subscription::class.',subscription']);
        Route::post('subscription/update/{subscription}', ['as' => 'admin.subscription.update', 'uses' => 'Subscriptions\Admin\SubscriptionController@update', 'middleware' => 'can:edit,'.\Czone\Subscriptions\Models\Subscription::class.',subscription']);
        Route::post('search-subscription', ['as' => 'admin.subscription.search', 'uses' => 'Subscriptions\Admin\SubscriptionController@search']);

    });

});