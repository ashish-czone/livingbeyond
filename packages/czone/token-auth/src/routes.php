<?php
Route::group(['middleware' => ['web']], function () {


    Route::group(['prefix' => 'api', 'middleware' => 'cors'], function()
    {
        Route::resource('authenticate', 'czone\tokenauth\controllers\AuthenticateController', ['only' => ['index']]);
        Route::post('authenticate', 'czone\tokenauth\controllers\AuthenticateController@authenticate');
    });


});