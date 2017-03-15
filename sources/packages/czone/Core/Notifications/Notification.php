<?php

namespace Czone\Core\Notifications;

use Czone\Core\Notifications\Models\EventLog;
use Czone\Core\Notifications\Models\NotificationLog;
use Czone\Core\Notifications\Models\NotificationTemplate;
use Czone\Sms\Gateways\SmsGatewayInterface;
use Mail;
use Czone\Core\Notifications\Models\Notification as NotificationModel;

class Notification {

    private static $templates = [];

    protected  $_smsGateway;

    public function __construct(SmsGatewayInterface $smsGateway){

        $this->_smsGateway = $smsGateway;
    }



    public function send($user, $data, $channels, $alias){


        foreach($channels as $channel){


            switch ($channel) {
                case 'email':
                    $template = $this->getTemplate($alias);
                    $message = $template->body;
                    $body = $this->replacePlaceholders($message, $data);
                    Mail::raw($body, function ($message) use ($template, $user) {
                        $message->subject($template->subject);
                        $message->to($user->email);
                    });
                    break;
                case 'sms':
                    $template = $this->getTemplate($alias);
                    $message = $template->body;
                    $body = $this->replacePlaceholders($message, $data);
                    $this->_smsGateway->sendSms($user->mobile, $body);
                    break;
                case 'otp':
                    $this->_smsGateway->sendOtp($user->mobile);
                    break;
                case 'database':
                    $this->saveNotification($user, $data['template']);
                    break;
                case 'log':
                    $this->saveNotificationLog($user, $data['template']);
            }
        }

    }

    public function replacePlaceholders($message, $data) {

        foreach ($data as $key => $val) {
            $message = preg_replace('/{' . $key . '}/', $val, $message);
        }
        return $message;
    }

    protected function getTemplate($alias){

        if(isset(static::$templates[$alias])){
            return static::$templates[$alias];
        }

        $templates = NotificationTemplate::select('notification_templates.template_id', 'notification_templates.subject', 'notification_templates.body', 'notification_templates.event_id', 'notification_templates.channel')
            ->leftJoin('notification_events', 'notification_events.event_id', '=', 'notification_templates.event_id')
            ->where('notification_events.alias', $alias)
            ->get()
        ;
        return static::$templates[$alias] = $templates;
    }

    protected function saveNotification($user, $template){

        $notification = new NotificationModel();
        $notification->event_id = $template->event_id;
        $notification->user_id = $user->id;
        $notification->data = json_encode($user);
        $notification->created_at = date('Y-m-d H:i:s');
        $notification->save();
    }

    protected function saveNotificationLog($user, $template){

        $notificationLogs = new NotificationLog();
        $notificationLogs->template_id = $template->template_id;
        $notificationLogs->user_id = $user->id;
        $notificationLogs->created_at = date('Y-m-d H:i:s');
        $notificationLogs->save();
    }


}