<?php
Route::group(['middleware' => ['web']], function () {


    Route::group(['prefix' => 'admin'], function()
    {
       // Route::get('login', ['as' => 'admin.login', 'uses' => 'czone\admin\controllers\LoginController@index']);

    });


});