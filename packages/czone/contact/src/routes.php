<?php
Route::group(['middleware' => ['web']], function () {

    Route::get('contact', 'czone\contact\controllers\ContactController@index');
    Route::post('contact', ['as' => 'contact.store', 'uses' => 'czone\contact\controllers\ContactController@store']);


    Route::group(['prefix' => 'api', 'middleware' => 'cors'], function()
    {
        Route::get('contact', 'czone\contact\controllers\ContactController@index');
        Route::post('contact', ['as' => 'contact.store', 'uses' => 'czone\contact\controllers\ContactController@store']);
    });



});