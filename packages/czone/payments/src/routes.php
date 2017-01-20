<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('payment', ['as' => 'payment.url', 'uses' => 'PaymentController@displayForm']);

        Route::get('payment/redirect', ['as' => 'payment.redirectUrl', 'uses' => 'PaymentController@callback']);
    });
});