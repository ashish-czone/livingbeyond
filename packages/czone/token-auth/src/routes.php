<?php
Route::group(['middleware' => ['web']], function () {


    Route::group(['prefix' => 'api', 'middleware' => 'cors'], function()
    {
        Route::resource('authenticate', 'AuthenticateController', ['only' => ['index']]);
        Route::post('authenticate', 'AuthenticateController@authenticate');


    });


});