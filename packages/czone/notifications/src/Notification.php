<?php

namespace Czone\Notifications;

use Czone\Sms\Gateways\Msg91Gateway;
use DB;
use Mail;
use Czone\Notifications\Models\Notification as NotificationModel;

class Notification {

    public static function send($users, $data){

        $templates = DB::table('notification_templates')
            ->select('notification_templates.subject', 'notification_templates.body', 'notification_templates.event_id', 'notification_templates.channel')
            ->leftJoin('notification_events', 'notification_events.event_id', '=', 'notification_templates.event_id')
            ->where('notification_events.alias', $data['event'])
            ->whereIn('notification_templates.channel', $data['channels'])
            ->get()
            ;

        foreach($templates as $template){
            if($template->channel == 'email'){
                foreach($users as $user){
                    Mail::raw($template->body, function ($message) use ($template, $user) {
                        $message->subject($template->subject);
                        $message->to($user->email);
                    });
                }
            }elseif($template->channel == 'sms'){
                $smsGateway = new Msg91Gateway();
                $message = $template->body;
                foreach($users as $user){
                    $params = $data['params'][$user->id];
                    $body = self::replacePlaceholders($message, $params);
                    $smsGateway->sendMessage($user->mobile, $body);
                }
            }elseif($template->channel == 'database'){
                foreach($users as $user){
                    $notification = new NotificationModel();
                    $notification->event_id = $template->event_id;
                    $notification->user_id = $user->id;
                    $notification->data = json_encode($user);
                    $notification->created_at = date('Y-m-d H:i:s');
                    $notification->save();
                }

            }
        }

    }

    public static function replacePlaceholders($string, $params) {
        foreach ($params as $key => $val) {
            $string = preg_replace('/{' . $key . '}/', $val, $string);
        }
        return $string;
    }
}