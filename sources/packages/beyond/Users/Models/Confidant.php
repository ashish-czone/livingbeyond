<?php

namespace Beyond\Users\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Confidant extends Model
{
    use Notifiable;

    protected $table = 'confidants';
    protected $primaryKey = 'confidant_id';
    public $timestamps = false;
    protected $fillable = ['user_id', 'name', 'email', 'address', 'city', 'state', 'pin', 'phone', 'notify_confidant'];

    const   PERMISSION_CAN_VIEW_CONFIDANTS      = 'confidants.can_view_confidant';
    const   PERMISSION_CAN_EDIT_CONFIDANTS      = 'confidants.can_edit_confidant';
    const   PERMISSION_CAN_ADD_CONFIDANTS       = 'confidants.can_add_confidant';
    const   PERMISSION_CAN_DELETE_CONFIDANTS    = 'confidants.can_delete_confidant';

    public function user()
    {
        return $this->belongsTo('Beyond\User\Models\User');
    }

    public function routeNotificationForSms()
    {
        return $this->phone;
    }

    public function getPlaceholders(){

        return [
            'confidant_id' => $this->confidant_id,
            'confidant_name' => $this->name,
            'confidant_email' => $this->email,
            'confidant_phone' => $this->phone,
            'confidant_address' => $this->address,
            'confidant_city'    => $this->city,
            'confidant_state'   =>  $this->state,
            'confidant_pin'    =>  $this->pin,
            'confidant_notify'    =>  $this->notify_confidant
        ];
    }

}