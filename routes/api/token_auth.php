<?php
Route::group(['middleware' => ['web']], function () {


    Route::group(['prefix' => 'api', 'middleware' => 'cors'], function()
    {
        Route::resource('authenticate', 'TokenAuth\AuthenticateController', ['only' => ['index']]);
        Route::post('authenticate', 'TokenAuth\AuthenticateController@authenticate');


    });


});