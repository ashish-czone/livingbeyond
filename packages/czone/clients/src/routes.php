<?php

Route::group(['middleware' => ['web']], function () {


    Route::group(['prefix' => 'admin'], function() {

        // Loads Index page

        Route::get('clients', ['as' => 'admin.clients.index', 'uses' => 'Admin\ClientsController@index', 'middleware' => 'can:view,'.\Czone\Clients\Models\Client::class]);

        // Saves client

        Route::post('clients/save', ['as' => 'admin.clients.save', 'uses' => 'Admin\ClientsController@save', 'middleware' => 'can:add,'.\Czone\Clients\Models\Client::class]);

        // Deletes client

        Route::post('clients/delete/{client}', ['as' => 'admin.clients.delete', 'uses' => 'Admin\ClientsController@delete', 'middleware' => 'can:delete,'.\Czone\Clients\Models\Client::class]);

        // Edits client

        Route::post('clients/edit/{client}', ['as' => 'admin.clients.edit', 'uses' => 'Admin\ClientsController@edit', 'middleware' => 'can:edit,'.\Czone\Clients\Models\Client::class]);
    });

});
