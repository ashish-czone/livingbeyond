<?php

namespace Czone\Core\Notifications;

use Benwilkins\FCM\FcmMessage;
use Czone\Core\Notifications\Models\NotificationTemplate;
use Czone\Sms\SmsMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\NexmoMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class EventNotification extends Notification
{
    use Queueable;

    protected $_event;

    static $templates = [];
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(AbstractEvent $event)
    {
        $this->_event = $event;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return $this->_event->getChannels();
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $template = $this->getTemplate($this->_event->getAlias(), 'email');
        $data = $this->_event->getData();
        $message = $this->replacePlaceholders($template->body, $data);
        $subject    =   $this->replacePlaceholders($template->subject, $data);

        $newMessage =  (new MailMessage)
                //->subject($template->subject)
                    ->subject($subject)
                ->line($message)
            ;

        if(isset($data['Event.attachment'])){

            $newMessage->attach($data['Event.attachment'], [
                'as' => $data['Event.attachment.name'],
                'mime' => 'application/pdf',
            ]);
        }

        if(isset($data['cc'])){

            $newMessage->cc($data['cc']);
        }

        if(isset($data['from']) &&  isset($data['from_name'])){

            $newMessage->from($data['from'],$data['from_name']);
        }

        return $newMessage;
    }

    protected function getTemplate($alias, $channel){

        if(isset(static::$templates[$alias])){
            return static::$templates[$alias];
        }

        $templates = NotificationTemplate::select('notification_templates.template_id', 'notification_templates.subject', 'notification_templates.body', 'notification_templates.event_id', 'notification_templates.channel')
            ->leftJoin('notification_events', 'notification_events.event_id', '=', 'notification_templates.event_id')
            ->where('notification_events.alias', $alias)
            ->where('notification_templates.channel', $channel)
            ->first()
        ;

        return static::$templates[$alias] = $templates;
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return $this->_event->getData();
    }

    /**
     * Get the Nexmo / SMS representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return NexmoMessage
     */
    public function toNexmo($notifiable)
    {
        $template = $this->getTemplate($this->_event->getAlias(), 'sms');
        $data = $this->_event->getData();
        $message = $this->replacePlaceholders($template->body, $data);

        return (new NexmoMessage())
            ->content($message);
    }

    public function toSms($notifiable)
    {
        $template = $this->getTemplate($this->_event->getAlias(), 'sms');
        $data = $this->_event->getData();
        $message = $this->replacePlaceholders($template->body, $data);

        return (new SmsMessage())
            ->content($message);
    }

    public function toFcm($notifiable)
    {

        $template = $this->getTemplate($this->_event->getAlias(), 'database');
        $data = $this->_event->getData();
        $body = $this->replacePlaceholders($template->body, $data);

        $message = new FcmMessage();
        $message->content([
            'title'        => $template->subject,
            'body'         => $body,
            'sound'        => '', // Optional
            'icon'         => '', // Optional
            'click_action' => '' // Optional
        ])->data([
            'param1' => '' // Optional
        ])->priority(FcmMessage::PRIORITY_HIGH); // Optional - Default is 'normal'.

        return $message;
    }

    protected function replacePlaceholders($message, $data) {
        foreach ($data as $key => $val) {
            if(!is_array($val)) {
                /*
                 *
                 *  placed array check because of channels in events,
                 *  notify not logged in event has array for channels, it produces error
                 *
                 * */
                $message = preg_replace('/{' . $key . '}/', $val, $message);
            }
        }
        return $message;
    }

}