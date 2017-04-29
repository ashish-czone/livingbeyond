<?php
namespace App\Http\Controllers\Frontend\Core\Notifications;

use App\Http\Controllers\FrontendController;
use JWTAuth;
use Request;
use Response;
use DB;
use Czone\Core\Notifications\Services\NotificationService;

class NotificationController extends FrontendController
{
    protected $_notificationService;
    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->_notificationService =   $notificationService;
        // Apply the jwt.auth middleware to all methods in this controller

        //$this->middleware('jwt.auth');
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

    public function index()
    {
        $notifications   =   $this->_notificationService->getUserNotifications(\Auth::id());

        return view('core.notifications.index', compact('notifications'));
    }

    public function fetch()
    {
        $notifications   =   $this->_notificationService->getUserNotificationsPaginated(\Auth::id());

        return response()->json($notifications );
    }
}