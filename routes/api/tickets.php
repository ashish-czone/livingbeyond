<?php

Route::group(['prefix' => 'api', 'middleware' => 'cors',  'namespace' => 'Frontend\Tickets'], function()
{
    Route::get('ticket', 'TicketController@index');
    Route::post('ticket', ['as' => 'api.ticket.store', 'uses' => 'TicketController@store']);
});