<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'adminAuth']], function(){

        Route::get('projects', ['as' => 'admin.projects', 'uses' => 'Projects\Admin\ProjectController@index', 'middleware' => 'can:view,'.\Czone\Projects\Models\Project::class]);
        Route::get('project/create', ['as' => 'admin.project.create', 'uses' => 'Projects\Admin\ProjectController@create', 'middleware' => 'can:add,'.\Czone\Projects\Models\Project::class]);
        Route::post('project/store', ['as' => 'admin.project.store', 'uses' => 'Projects\Admin\ProjectController@store', 'middleware' => 'can:add,'.\Czone\Projects\Models\Project::class]);
        Route::post('project/delete/{project}', ['as' => 'admin.project.delete', 'uses' => 'Projects\Admin\ProjectController@destroy', 'middleware' => 'can:delete,'.\Czone\Projects\Models\Project::class.',project']);
        Route::get('project/{project}/edit', ['as' => 'admin.project.edit', 'uses' => 'Projects\Admin\ProjectController@edit', 'middleware' => 'can:edit,'.\Czone\Projects\Models\Project::class.',project']);
        Route::post('project/update/{project}', ['as' => 'admin.project.update', 'uses' => 'Projects\Admin\ProjectController@update', 'middleware' => 'can:edit,'.\Czone\Projects\Models\Project::class.',project']);


        Route::get('project-tickets', ['as' => 'admin.projectTicket', 'uses' => 'Projects\Admin\ProjectTicketController@index', 'middleware' => 'can:view,'.\Czone\Ticket\Models\Ticket::class]);
        Route::get('project-ticket/create', ['as' => 'admin.projectTicket.create', 'uses' => 'Projects\Admin\ProjectTicketController@create', 'middleware' => 'can:add,'.\Czone\Ticket\Models\Ticket::class]);
        Route::post('project-ticket/store', ['as' => 'admin.projectTicket.store', 'uses' => 'Projects\Admin\ProjectTicketController@store', 'middleware' => 'can:add,'.\Czone\Ticket\Models\Ticket::class]);
        Route::post('project-tickets/delete/{ticket}', ['as' => 'admin.projectTicket.delete', 'uses' => 'Projects\Admin\ProjectTicketController@destroy', 'middleware' => 'can:delete,'.\Czone\Ticket\Models\Ticket::class.',ticket']);
        Route::get('project-tickets/{ticket}/edit', ['as' => 'admin.projectTicket.edit', 'uses' => 'Projects\Admin\ProjectTicketController@edit']);
        Route::post('project-tickets/update/{ticket}', ['as' => 'admin.projectTicket.update', 'uses' => 'Projects\Admin\ProjectTicketController@update']);


    });

});