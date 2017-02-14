<?php

Route::group(['prefix' => 'api', 'middleware' => 'cors'], function()
{
    Route::get('ticket', 'Tickets\TicketController@index');
    Route::post('ticket', ['as' => 'api.ticket.store', 'uses' => 'Tickets\TicketController@store']);
});