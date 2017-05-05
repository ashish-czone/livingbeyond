<?php

namespace Czone\Core\Users\Listeners;

use Czone\Core\Media\Models\Media;
use Illuminate\Auth\Events\Authenticated;

use Czone\Core\Notifications\Services\NotificationService;

class AuthenticatedListener
{
    public function handle(Authenticated $event){
        /*$profilepic = Media::select('file_path','thumbnails')
            ->where('uploadable_id', '=', $event->user->id)
            ->where('collection', '=', 'avatar')->first();

        if($profilepic){
            $thumbnails = json_decode($profilepic->thumbnails);
            session(['avatar' => !is_null($thumbnails) ? $thumbnails->SMALL_IMAGE : $profilepic->file_path ]);
        }

        $notification   =   new NotificationService();
        $notify =   $notification->getUserUnreadNotifications($event->user->id);
        session(['notify' => $notify ? $notify : NULL ]);*/
    }
}