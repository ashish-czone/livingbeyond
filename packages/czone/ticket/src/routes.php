<?php
Route::group(['middleware' => ['web']], function () {

    Route::get('ticket', 'TicketController@index');
    Route::post('ticket', ['as' => 'ticket.store', 'uses' => 'TicketController@store']);


    Route::group(['prefix' => 'api', 'middleware' => 'cors'], function()
    {
        Route::get('ticket', 'TicketController@index');
        Route::post('ticket', ['as' => 'api.ticket.store', 'uses' => 'TicketController@store']);
    });

    Route::group(['prefix' => 'admin', ['middleware' => 'adminAuth']], function()
    {

        Route::get('ticket', ['as' => 'admin.ticket', 'uses' =>'Admin\TicketController@index']);
        Route::get('ticket/lists', ['as' => 'admin.ticket.lists', 'uses' =>'Admin\TicketController@lists']);
        Route::get('ticket/delete/{ticket_id?}', ['as' => 'admin.ticket.delete', 'uses' =>'Admin\TicketController@destroy']);

    });

});