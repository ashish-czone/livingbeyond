<?php

namespace Beyond\Users\Models;

use Illuminate\Database\Eloquent\Model;

class Confidant extends Model
{

    protected $table = 'confidants';
    protected $primaryKey = 'confidant_id';
    public $timestamps = false;
    protected $fillable = ['user_id', 'name', 'email', 'address', 'city', 'state', 'pin', 'phone', 'notify_confidant'];

    const   PERMISSION_CAN_VIEW_CONFIDANTS = 'confidants.can_view_confidant';
    const   PERMISSION_CAN_EDIT_CONFIDANTS = 'confidants.can_edit_confidant';
    const   PERMISSION_CAN_ADD_CONFIDANTS = 'confidants.can_add_confidant';
    const   PERMISSION_CAN_DELETE_CONFIDANTS = 'confidants.can_delete_confidant';

    public function user()
    {
        return $this->belongsTo('Beyond\User\Models\User');
    }

}