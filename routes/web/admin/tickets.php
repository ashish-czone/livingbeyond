<?php

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':admin'], 'namespace' => 'Admin'], function () {

    Route::group(['prefix' => 'admin', ['middleware' => 'adminAuth']], function()
    {
        Route::get('ticket', ['as' => 'admin.ticket', 'uses' =>'Tickets\TicketController@index', 'middleware' => 'can:view,'.\Czone\Ticket\Models\Ticket::class]);
        Route::post('ticket/delete/{ticket}', ['as' => 'admin.ticket.delete', 'uses' =>'Tickets\TicketController@destroy', 'middleware' => 'can:delete,'.\Czone\Ticket\Models\Ticket::class.',ticket']);
        Route::post('ticket-search', ['as' => 'admin.ticket.search', 'uses' =>'Tickets\TicketController@search']);

    });

});