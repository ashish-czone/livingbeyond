<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('subscriptions', ['as' => 'subscriptions.create', 'uses' => 'SubscriptionTypeController@index']);

        Route::post('subscriptions', ['as' => 'order.store', 'uses' => 'SubscriptionTypeController@store']);

    });

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
        Route::get('subscription-types', ['as' => 'admin.subscriptionType.index', 'uses' => 'Admin\SubscriptionTypeController@showTypes']);
        Route::get('subscription-type/create', ['as' => 'admin.subscriptionType.create', 'uses' => 'Admin\SubscriptionTypeController@create']);
        Route::post('subscription-type/create/{subscription_type_id?}', ['as' => 'admin.subscriptionType.store', 'uses' => 'Admin\SubscriptionTypeController@store']);
        Route::post('subscription-type/delete/{subscription_type_id}', ['as' => 'admin.subscriptionType.delete', 'uses' => 'Admin\SubscriptionTypeController@destroy']);
        Route::get('subscription-type/{subscription_type_id}/edit', ['as' => 'admin.subscriptionType.edit', 'uses' => 'Admin\SubscriptionTypeController@edit']);

        Route::get('subscriptions', ['as' => 'admin.subscription.index', 'uses' => 'Admin\SubscriptionController@index']);
        Route::get('subscription/create', ['as' => 'admin.subscription.create', 'uses' => 'Admin\SubscriptionController@create']);
        Route::post('subscription/create/{subscription_id?}', ['as' => 'admin.subscription.store', 'uses' => 'Admin\SubscriptionController@store']);
        Route::post('subscription/delete/{subscription_id}', ['as' => 'admin.subscription.delete', 'uses' => 'Admin\SubscriptionController@destroy']);
        Route::get('subscription/{subscription_id}/edit', ['as' => 'admin.subscription.edit', 'uses' => 'Admin\SubscriptionController@edit']);

    });

});