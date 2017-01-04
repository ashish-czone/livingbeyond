<?php

namespace Czone\Notifications;

use Czone\Notifications\Models\NotificationLog;
use Czone\Sms\Gateways\Msg91Gateway;
use DB;
use Mail;
use Czone\Notifications\Models\Notification as NotificationModel;

class Notification {

    public static function send($user, $data, $channels){

        $templates = static::getTemplate($data, $channels);

        foreach($templates as $template){

            static::saveNotificationLogs($user, $template);

            switch ($template->channel) {
                case 'email':
                    Mail::raw($template->body, function ($message) use ($template, $user) {
                        $message->subject($template->subject);
                        $message->to($user->email);
                    });
                    break;
                case 'sms':
                    $smsGateway = new Msg91Gateway();
                    $message = $template->body;
                    $placeholders = $data['placeholders'];
                    $body = self::replacePlaceholders($message, $placeholders, $user);
                    $smsGateway->sendMessage($user->mobile, $body);
                    break;
                case 'database':
                    static::saveNotifications($user, $template);
                    break;
            }
        }

    }

    public static function replacePlaceholders($message, $placeholders, $user) {
        /*foreach ($params as $key => $val) {
            $string = preg_replace_callback('/{*}/', function($matches){
                return ;
            }, $message);
        }*/

        preg_match_all('/:(.*?)\}/', $message, $matches);

        foreach($matches[1] as $match){
            $string = preg_replace('/{User:' . $match . '}/', $user->$match, $message);
        }

        return $string;
    }

    protected static function getTemplate($data, $channels){

        $templates = DB::table('notification_templates')
            ->select('notification_templates.template_id', 'notification_templates.subject', 'notification_templates.body', 'notification_templates.event_id', 'notification_templates.channel')
            ->leftJoin('notification_events', 'notification_events.event_id', '=', 'notification_templates.event_id')
            ->where('notification_events.alias', $data['event'])
            ->whereIn('notification_templates.channel', $channels)
            ->get()
        ;
        return $templates;
    }

    protected static function saveNotifications($user, $template){

        $notification = new NotificationModel();
        $notification->event_id = $template->event_id;
        $notification->user_id = $user->id;
        $notification->data = json_encode($user);
        $notification->created_at = date('Y-m-d H:i:s');
        $notification->save();
    }

    protected static function saveNotificationLogs($user, $template){

        $notificationLogs = new NotificationLog();
        $notificationLogs->template_id = $template->template_id;
        $notificationLogs->user_id = $user->id;
        $notificationLogs->created_at = date('Y-m-d H:i:s');
        $notificationLogs->save();
    }
}