<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::get('ticket', 'Tickets\TicketController@index');
    Route::post('ticket', ['as' => 'ticket.store', 'uses' => 'Tickets\TicketController@store']);
});

