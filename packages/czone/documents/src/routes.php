<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('documents', ['as' => 'documents', 'uses' => 'DocumentsController@index', 'middleware' => 'can:view,'.\Czone\Documents\Models\Document::class]);
        //Route::get('documents/display/{document}', ['as' => 'documents', 'uses' => 'DocumentsController@index', 'middleware' => 'can:display,'.\Czone\Documents\Models\Document::class]);
        Route::post('documents/create', ['as' => 'documents.create']);

        Route::post('documents/store', ['as' => 'documents.store', 'uses' => 'DocumentsController@store', 'middleware' => 'can:add,'.\Czone\Documents\Models\Document::class]);

        Route::get('documents/edit/{document}', ['as' => 'documents.edit', 'uses' => 'DocumentsController@edit']);

        Route::post('documents/update/{document}', ['as' => 'documents.update', 'uses' => 'DocumentsController@update','middleware' => 'can:edit,document']);

        Route::post('documents/delete/{document}', ['as' => 'documents.delete', 'uses' => 'DocumentsController@delete', 'middleware' => 'can:delete,document']);
    });

});