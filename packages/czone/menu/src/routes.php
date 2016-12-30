<?php
Route::group(['middleware' => ['web']], function () {

    Route::get('menu', ['as' => 'menu.list', 'uses' => 'czone\menu\controllers\MenuController@index']);
    Route::group(['prefix' => 'admin'], function()
    {


    });


});