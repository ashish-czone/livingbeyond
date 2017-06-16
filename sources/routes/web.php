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
include('web/frontend/frontend.php');
include('web/frontend/sms.php');
include('web/frontend/subscriptions.php');
include('web/frontend/tickets.php');
include('web/frontend/core/users.php');
include('web/frontend/sales/orders.php');
include('web/frontend/sales/payments.php');
include('web/frontend/beyond/documents.php');
include('web/frontend/beyond/finclosure.php');
include('web/frontend/beyond/users.php');
include('web/frontend/beyond/consultants.php');
include('web/frontend/beyond/investments.php');
include('web/frontend/beyond/epilogues.php');
include ('web/frontend/core/notifications.php');
//------


//---section for ADMIN routes
include('web/admin/projects.php');
include('web/admin/subscriptions.php');
include('web/admin/tickets.php');

include('web/admin/core/users.php');
include('web/admin/core/authorization.php');
include('web/admin/core/notification.php');
include('web/admin/beyond/documents.php');
//------





