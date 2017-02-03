<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('documents', ['as' => 'documents', 'uses' => 'DocumentsController@index']);
    });

});