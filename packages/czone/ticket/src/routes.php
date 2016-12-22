<?php
Route::group(['middleware' => ['web']], function () {

    Route::get('contact', 'czone\ticket\controllers\TicketController@index');
    Route::post('contact', ['as' => 'ticket.store', 'uses' => 'czone\ticket\controllers\TicketController@store']);


    Route::group(['prefix' => 'api', 'middleware' => 'cors'], function()
    {
        Route::get('contact', 'czone\ticket\controllers\TicketController@index');
        Route::post('contact', ['as' => 'api.ticket.store', 'uses' => 'czone\ticket\controllers\TicketController@store']);
    });



});