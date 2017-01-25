<?php

Route::group(['middleware' => ['web']], function () {

    Route::get('context', ['as' => 'context', 'uses' => 'ContextController@index']);


});

