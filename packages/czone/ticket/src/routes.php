<?php
Route::group(['middleware' => ['web']], function () {

    Route::get('ticket', 'czone\ticket\controllers\TicketController@index');
    Route::post('ticket', ['as' => 'ticket.store', 'uses' => 'czone\ticket\controllers\TicketController@store']);


    Route::group(['prefix' => 'api', 'middleware' => 'cors'], function()
    {
        Route::get('ticket', 'czone\ticket\controllers\TicketController@index');
        Route::post('ticket', ['as' => 'api.ticket.store', 'uses' => 'czone\ticket\controllers\TicketController@store']);
    });

    Route::group(['prefix' => 'admin', ['middleware' => 'adminAuth']], function()
    {

        Route::get('ticket', ['as' => 'admin.ticket', 'uses' =>'czone\ticket\controllers\admin\TicketController@index']);
        Route::get('ticket/lists', ['as' => 'admin.ticket.lists', 'uses' =>'czone\ticket\controllers\admin\TicketController@lists']);
        Route::get('ticket/delete/{ticket_id?}', ['as' => 'admin.ticket.delete', 'uses' =>'czone\ticket\controllers\admin\TicketController@destroy']);

    });

});