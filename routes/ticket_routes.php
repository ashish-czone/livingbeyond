<?php
Route::group(['middleware' => ['web']], function () {

    Route::get('ticket', 'Tickets\TicketController@index');
    Route::post('ticket', ['as' => 'ticket.store', 'uses' => 'Tickets\TicketController@store']);


    Route::group(['prefix' => 'api', 'middleware' => 'cors'], function()
    {
        Route::get('ticket', 'Tickets\TicketController@index');
        Route::post('ticket', ['as' => 'api.ticket.store', 'uses' => 'Tickets\TicketController@store']);
    });

    Route::group(['prefix' => 'admin', ['middleware' => 'adminAuth']], function()
    {
        Route::get('ticket', ['as' => 'admin.ticket', 'uses' =>'Tickets\Admin\TicketController@index', 'middleware' => 'can:view,'.\Czone\Ticket\Models\Ticket::class]);
        Route::post('ticket/delete/{ticket}', ['as' => 'admin.ticket.delete', 'uses' =>'Tickets\Admin\TicketController@destroy', 'middleware' => 'can:delete,'.\Czone\Ticket\Models\Ticket::class.',ticket']);
        Route::post('ticket-search', ['as' => 'admin.ticket.search', 'uses' =>'Tickets\Admin\TicketController@search']);

    });

});