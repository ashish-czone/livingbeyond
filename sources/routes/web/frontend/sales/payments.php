<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::group(['middleware' => ['auth', 'shareDocument']], function () {

        Route::post('payment/', ['as' => 'payment.url', 'uses' => 'Sales\Orders\PaymentController@displayForm']);
        Route::post('payment/postForm', ['as' => 'payment.postForm', 'uses' => 'Sales\Orders\PaymentController@postForm']);
        Route::post('payment/response', ['as' => 'payment.response', 'uses' => 'Sales\Orders\PaymentController@response']);
        Route::post('payment/confirmation', ['as' => 'payment.confirmation', 'uses' => 'Sales\Orders\PaymentController@confirmation']);

        Route::post('payment/redirect', ['as' => 'payment.redirectUrl', 'uses' => 'Sales\Orders\PaymentController@callback']);
    });
});