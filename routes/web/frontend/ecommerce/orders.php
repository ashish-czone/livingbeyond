<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('order/{order_id}', ['as' => 'payment.create', 'uses' => 'Ecommerce\Orders\PaymentController@displayForm']);

        Route::post('payment/url', ['as' => 'payment.url', 'uses' => 'Ecommerce\Orders\PaymentController@payment']);

        Route::get('payment/response', ['as' => 'payment.redirectUrl', 'uses' => 'Ecommerce\Orders\PaymentController@callback']);
    });
});