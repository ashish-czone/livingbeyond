<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::group(['middleware' => ['auth', 'shareDocument']], function () {
        Route::get('subscription', ['as' => 'subscriptions.create', 'uses' => 'Subscriptions\SubscriptionTypeController@index']);
        Route::post('subscription', ['as' => 'order.store', 'uses' => 'Subscriptions\SubscriptionTypeController@store']);
        Route::get('subscribeorrenew', ['as' => 'subscriptions.createorrenew', 'uses' => 'Subscriptions\SubscriptionTypeController@subscribeOrRenew']);
    });
});

