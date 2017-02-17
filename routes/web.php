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

include_once('web/frontend.php');
include_once('web/users.php');
include_once('web/tickets.php');
include_once('web/subscriptions.php');
include_once('web/authorization.php');
include_once('web/notifications.php');
include_once('web/orders.php');
include_once('web/payments.php');
include_once('web/projects.php');
include_once('web/sms.php');


//--- including route files for Living Beyond module
include_once('web/beyond/documents.php');
include_once('web/beyond/users.php');
include_once('web/beyond/finclosure.php');
