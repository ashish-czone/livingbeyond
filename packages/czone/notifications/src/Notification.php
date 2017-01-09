<?php

namespace Czone\Notifications;

use Czone\Notifications\Models\EventLog;
use Czone\Notifications\Models\NotificationLog;
use Czone\Sms\Gateways\SmsGatewayInterface;
use DB;
use Mail;
use Czone\Notifications\Models\Notification as NotificationModel;

class Notification {

    private static $templates = [];

    protected  $_smsGateway;

    public function __construct(SmsGatewayInterface $smsGateway){

        $this->_smsGateway = $smsGateway;
    }


    public function send($user, $data, $channels, $alias){

        if(in_array('log', $channels)){
            $this->storeEventLog($user, $data, $alias);
        }

        $templates = $this->getTemplate($alias, $channels);

        foreach($templates as $template){

            $this->saveNotificationLogs($user, $template);

            switch ($template->channel) {
                case 'email':
                    $message = $template->body;
                    $body = $this->replacePlaceholders($message, $data);
                    Mail::raw($body, function ($message) use ($template, $user) {
                        $message->subject($template->subject);
                        $message->to($user->email);
                    });
                    break;
                case 'sms':
                    $message = $template->body;
                    $body = $this->replacePlaceholders($message, $data);
                    $this->_smsGateway->sendSms($user->mobile, $body);
                    break;
                case 'otp':
                    $this->_smsGateway->sendOtp($user->mobile);
                    break;
                case 'database':
                    $this->saveNotifications($user, $template);
                    break;
            }
        }

    }

    public function replacePlaceholders($message, $data) {

        foreach ($data as $key => $val) {
            $message = preg_replace('/{' . $key . '}/', $val, $message);
        }
        return $message;
    }

    protected function getTemplate($alias, $channels){

        if(isset(static::$templates[$alias])){
            return static::$templates[$alias];
        }

        $templates = DB::table('notification_templates')
            ->select('notification_templates.template_id', 'notification_templates.subject', 'notification_templates.body', 'notification_templates.event_id', 'notification_templates.channel')
            ->leftJoin('notification_events', 'notification_events.event_id', '=', 'notification_templates.event_id')
            ->where('notification_events.alias', $alias)
            ->whereIn('notification_templates.channel', $channels)
            ->get()
        ;
        return static::$templates[$alias] = $templates;
    }

    protected function saveNotifications($user, $template){

        $notification = new NotificationModel();
        $notification->event_id = $template->event_id;
        $notification->user_id = $user->id;
        $notification->data = json_encode($user);
        $notification->created_at = date('Y-m-d H:i:s');
        $notification->save();
    }

    protected function saveNotificationLogs($user, $template){

        $notificationLogs = new NotificationLog();
        $notificationLogs->template_id = $template->template_id;
        $notificationLogs->user_id = $user->id;
        $notificationLogs->created_at = date('Y-m-d H:i:s');
        $notificationLogs->save();
    }

    protected function storeEventLog($user, $data, $alias){

        $eventId = DB::table('notification_events')
            ->select('event_id')
            ->where('alias', $alias)
            ->value('event_id')
            ;
        $message = $this->replacePlaceholders($data['logTemplate'], $data);

        $eventLog = new EventLog();
        $eventLog->event_id = $eventId;
        $eventLog->user_id = $user->id;
        $eventLog->message = $message;
        $eventLog->created_at = date('Y-m-d H:i:s');
        $eventLog->save();
    }
}