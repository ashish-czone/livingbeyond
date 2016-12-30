<?php

namespace Czone\Notifications;

use Czone\Sms\Gateways\Msg91Gateway;
use DB;
use Mail;

class Notification {

    public static function send($users, $data){

        $template = DB::table('notification_templates')
            ->select('subject', 'body')
            ->leftJoin('notification_events', 'notification_events.event_id', '=', 'notification_templates.event_id')
            ->where('notification_events.alias', $data['event'])
            ->where('notification_templates.type', $data['type'])
            ->first()
            ;


        if($data['type'] == 'sms'){
            $smsGateway = new Msg91Gateway();
            $message = $template->body;
            foreach($users as $user){
                $smsGateway->sendMessage($user->mobile, $message);
            }
        }

        if($data['type'] == 'email'){
            foreach($users as $user){
                Mail::raw($template->body, function ($message) use ($template, $user) {
                    $message->subject($template->subject);
                    $message->to($user->email);
                });
            }
        }


    }
}