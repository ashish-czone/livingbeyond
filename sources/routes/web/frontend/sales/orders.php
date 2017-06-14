<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::group(['middleware' => ['auth', 'shareDocument']], function () {

        Route::get('order/{subscription_type_id}', ['as' => 'payment.create', 'uses' => 'Sales\Orders\PaymentController@displayForm']);

        //Route::post('payment', ['as' => 'payment.url', 'uses' => 'Sales\Orders\PaymentController@payment']);

        Route::get('payment/response', ['as' => 'payment.redirectUrl', 'uses' => 'Sales\Orders\PaymentController@callback']);
    });
});