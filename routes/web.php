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
//--- section for FRONTEND routes
include_once('web/frontend/frontend.php');
include_once('web/frontend/orders.php');
include_once('web/frontend/payments.php');
include_once('web/frontend/sms.php');
include_once('web/frontend/subscriptions.php');
include_once('web/frontend/tickets.php');
include_once('web/frontend/users.php');
include_once('web/frontend/beyond/documents.php');
include_once('web/frontend/beyond/finclosure.php');
include_once('web/frontend/beyond/users.php');
//------


//---section for ADMIN routes
include_once('web/admin/core.php');
include_once('web/admin/projects.php');
include_once('web/admin/subscriptions.php');
include_once('web/admin/tickets.php');
include_once('web/admin/users.php');
include_once('web/admin/beyond/documents.php');
//------





