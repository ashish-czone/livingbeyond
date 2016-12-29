<?php

namespace Czone\Notifications;

use DB;
use Mail;

class Notification {

    public function send($users, $data){

        $template = DB::table('notification_templates')
            ->leftJoin('notification_events', 'notification_events.event_id', '=', 'notification_templates.event_id')
            ->where('notification_events.alias', $data['event'])
            ->where('notification_templates.type', $data['type'])
            ->first()
            ;

        dd($template);
    }
}