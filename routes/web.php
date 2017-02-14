<?php


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of the routes that are handled
| by your application. Just tell Laravel the URIs it should respond
| to using a Closure or controller method. Build something great!
|
*/

include_once('ticket_routes.php');



/*Route::get('/', function () {
    return view('welcome');
});*/

Route::group(['prefix' => 'test'], function()
{
    Route::get('vue', 'UnitTestController@showVue');
    Route::get('create-post', 'UnitTestController@create');
   // Route::post('vue-form', 'UnitTestController@save');

    Route::post('create-post', 'UnitTestController@save');
});


/*Route::group(['prefix' => 'api', 'middleware' => 'cors'], function()
{
    Route::resource('authenticate', 'AuthenticateController', ['only' => ['index']]);
    Route::post('authenticate', 'AuthenticateController@authenticate');
});*/
