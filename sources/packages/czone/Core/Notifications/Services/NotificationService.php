<?php
    namespace Czone\Core\Notifications\Services;

    use Czone\Core\Notifications\Models\Notification;
    use DB;

    class NotificationService{

        public function getUserNotifications($userId    =   0)
        {
            $notifications   =   Notification::select('notifications.*')
                                ->where('notifications.notifiable_id', $userId)
                                ->orderBy('notifications.created_at', 'desc')
                                ->get();

            return $notifications;
        }

        public function getUserNotificationsPaginated($userId    =   0)
        {
            $notifications   =   Notification::select('notifications.*')
                ->where('notifications.notifiable_id', $userId)
                ->orderBy('notifications.created_at', 'desc')
                ->paginate();
            $notification_ids   =   $notifications->pluck('id')->all();

            Notification::whereIn('id',$notification_ids)
                            ->where('read_at', NULL)
                          ->update(['read_at'=> new \DateTime()])  ;

            return $notifications;
        }

        public function getUserUnreadNotifications($userId = 0)
        {
            $unread =   Notification::select('id')
                        ->where('notifications.notifiable_id', $userId)
                        ->where('notifications.read_at', NULL)
                        ->count();

            return $unread;
        }
    }