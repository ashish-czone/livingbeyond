<?php
    namespace Czone\Core\Notifications\Services;

    use Czone\Core\Notifications\Models\Notification;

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

            return $notifications;
        }
    }