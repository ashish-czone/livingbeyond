<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        //Route::get('documents', ['as' => 'documents', 'uses' => 'DocumentsController@index','middleware' => 'can:view,'.\Czone\Documents\Models\Document::class]);
        Route::get('documents', ['as' => 'documents', 'uses' => 'DocumentsController@index']);
        Route::post('documents/store', ['as' => 'documents.store', 'uses' => 'DocumentsController@store']);
        Route::post('documents/edit/{id}', ['as' => 'documents.edit', 'uses' => 'DocumentsController@edit']);
        Route::post('documents/update/{id}', ['as' => 'documents.update', 'uses' => 'DocumentsController@update']);
        Route::post('documents/delete/{id}', ['as' => 'documents.delete', 'uses' => 'DocumentsController@delete']);
    });

});