<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
//define('CALLED_VIA_API', true);
include_once('api/users.php');
include_once('api/tickets.php');
include_once('api/notifications.php');
include_once('api/token_auth.php');


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');


