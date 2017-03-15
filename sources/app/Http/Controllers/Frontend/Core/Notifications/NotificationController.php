<?php
namespace App\Http\Controllers\Frontend\Core\Notifications;

use App\Http\Controllers\FrontendController;
use JWTAuth;
use Request;
use Response;
use DB;

class NotificationController extends FrontendController
{

    public function __construct()
    {
        parent::__construct();
        // Apply the jwt.auth middleware to all methods in this controller

        $this->middleware('jwt.auth');
    }


    public function getNotifications(){

        $userId = Request::input('id');
        if($userId){
            $notifications = DB::table('notifications')
                ->select('notifications.data', 'notification_events.name')
                ->join('notification_events', 'notification_events.event_id', '=', 'notifications.event_id')
                ->where('notifications.user_id', $userId)
                ->get()
                ;
            return Response::json(compact('notifications'));
        }

    }
}