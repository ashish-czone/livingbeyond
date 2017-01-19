<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('payment/{order_id}', ['as' => 'payment.create', 'uses' => 'PaymentController@displayForm']);
    });
});