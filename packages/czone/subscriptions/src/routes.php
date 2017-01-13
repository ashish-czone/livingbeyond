<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
        Route::get('subscription-types', ['as' => 'subscription.types', 'uses' => 'Admin\SubscriptionController@showTypes']);

    });

});