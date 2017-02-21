<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('order/{order_id}', ['as' => 'payment.create', 'uses' => 'Orders\PaymentController@displayForm']);

        Route::post('payment/url', ['as' => 'payment.url', 'uses' => 'Orders\PaymentController@payment']);

        Route::get('payment/response', ['as' => 'payment.redirectUrl', 'uses' => 'Orders\PaymentController@callback']);
    });
});