<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('order/{order_id}', ['as' => 'payment.create', 'uses' => 'PaymentController@displayForm']);

        Route::post('payment/url', ['as' => 'payment.url', 'uses' => 'PaymentController@payment']);

        Route::get('payment/response', ['as' => 'payment.redirectUrl', 'uses' => 'PaymentController@callback']);
    });
});