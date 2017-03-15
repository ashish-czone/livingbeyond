<?php

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':admin'], 'namespace' => 'Admin'], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'adminAuth']], function(){

        Route::get('projects', ['as' => 'admin.projects', 'uses' => 'Projects\ProjectController@index', 'middleware' => 'can:view,'. \Czone\Pms\Projects\Models\Project::class]);
        Route::get('project/create', ['as' => 'admin.project.create', 'uses' => 'Projects\ProjectController@create', 'middleware' => 'can:add,'. \Czone\Pms\Projects\Models\Project::class]);
        Route::post('project/store', ['as' => 'admin.project.store', 'uses' => 'Projects\ProjectController@store', 'middleware' => 'can:add,'. \Czone\Pms\Projects\Models\Project::class]);
        Route::post('project/delete/{project}', ['as' => 'admin.project.delete', 'uses' => 'Projects\ProjectController@destroy', 'middleware' => 'can:delete,'. \Czone\Pms\Projects\Models\Project::class.',project']);
        Route::get('project/{project}/edit', ['as' => 'admin.project.edit', 'uses' => 'Projects\ProjectController@edit', 'middleware' => 'can:edit,'. \Czone\Pms\Projects\Models\Project::class.',project']);
        Route::post('project/update/{project}', ['as' => 'admin.project.update', 'uses' => 'Projects\ProjectController@update', 'middleware' => 'can:edit,'. \Czone\Pms\Projects\Models\Project::class.',project']);


        Route::get('project-tickets', ['as' => 'admin.projectTicket', 'uses' => 'Projects\ProjectTicketController@index', 'middleware' => 'can:view,'.\Czone\Ticket\Models\Ticket::class]);
        Route::get('project-ticket/create', ['as' => 'admin.projectTicket.create', 'uses' => 'Projects\ProjectTicketController@create', 'middleware' => 'can:add,'.\Czone\Ticket\Models\Ticket::class]);
        Route::post('project-ticket/store', ['as' => 'admin.projectTicket.store', 'uses' => 'Projects\ProjectTicketController@store', 'middleware' => 'can:add,'.\Czone\Ticket\Models\Ticket::class]);
        Route::post('project-tickets/delete/{ticket}', ['as' => 'admin.projectTicket.delete', 'uses' => 'Projects\ProjectTicketController@destroy', 'middleware' => 'can:delete,'.\Czone\Ticket\Models\Ticket::class.',ticket']);
        Route::get('project-tickets/{ticket}/edit', ['as' => 'admin.projectTicket.edit', 'uses' => 'Projects\ProjectTicketController@edit']);
        Route::post('project-tickets/update/{ticket}', ['as' => 'admin.projectTicket.update', 'uses' => 'Projects\ProjectTicketController@update']);


    });

});