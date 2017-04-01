<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::group(['middleware' => ['auth', 'shareDocument']], function () {

        Route::get('payment', ['as' => 'payment.url', 'uses' => 'Sales\Orders\PaymentController@displayForm']);

        Route::get('payment/redirect', ['as' => 'payment.redirectUrl', 'uses' => 'Sales\Orders\PaymentController@callback']);
    });
});