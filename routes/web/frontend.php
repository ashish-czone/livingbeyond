<?php
Route::group(['middleware' => ['web']], function () {

    Route::get('/', ['as' => 'home', 'uses' => 'Frontend\HomeController@index']);
});