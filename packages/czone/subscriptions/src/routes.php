<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
        Route::get('subscription-types', ['as' => 'admin.subscription.types', 'uses' => 'Admin\SubscriptionController@showTypes']);
        Route::get('subscription-types/create', ['as' => 'admin.subscription.create', 'uses' => 'Admin\SubscriptionController@create']);
        Route::post('subscription-types/create/{subscription_type_id?}', ['as' => 'admin.subscription.store', 'uses' => 'Admin\SubscriptionController@store']);
        Route::post('subscription-types/delete/{subscription_type_id}', ['as' => 'admin.subscription.delete', 'uses' => 'Admin\SubscriptionController@destroy']);
        Route::get('subscription-types/{subscription_type_id}/edit', ['as' => 'admin.subscription.edit', 'uses' => 'Admin\SubscriptionController@edit']);


    });

});