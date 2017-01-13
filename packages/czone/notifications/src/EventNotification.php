<?php

namespace Czone\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\NexmoMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class EventNotification extends Notification
{
    use Queueable;

    protected $_event;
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
        $template = $this->getTemplate($this->_event->getAlias());

        return (new MailMessage)
                ->subject($this->_event->getAlias())
                ->line($this->getTemplate($this->_event->getAlias()))
            ;
    }

    protected function getTemplate($alias){

        if(isset(static::$templates[$alias])){
            return static::$templates[$alias];
        }

        $templates = DB::table('notification_templates')
            ->select('notification_templates.template_id', 'notification_templates.subject', 'notification_templates.body', 'notification_templates.event_id', 'notification_templates.channel')
            ->leftJoin('notification_events', 'notification_events.event_id', '=', 'notification_templates.event_id')
            ->where('notification_events.alias', $alias)
            ->get()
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
        return (new NexmoMessage())
            ->content('Your SMS message content');
    }
}