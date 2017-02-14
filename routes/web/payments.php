<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('payment', ['as' => 'payment.url', 'uses' => 'Orders\PaymentController@displayForm']);

        Route::get('payment/redirect', ['as' => 'payment.redirectUrl', 'uses' => 'Orders\PaymentController@callback']);
    });
});