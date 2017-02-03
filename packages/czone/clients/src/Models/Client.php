<?php

namespace Czone\Clients\Models;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    const PERMISSION_CAN_VIEW_CLIENTS   = 'clients.can_view_clients';
    const PERMISSION_CAN_ADD_CLIENTS    = 'clients.can_add_clients';
    const PERMISSION_CAN_EDIT_CLIENTS   = 'clients.can_edit_clients';
    const PERMISSION_CAN_DELETE_CLIENTS = 'clients.can_delete_clients';

    protected $fillable = ['id', 'phone','contact_person', 'email','website', 'address','office_address','type','reffrence'];

    protected $appends = ['edit_url', 'delete_url'];

    public function getDeleteUrlAttribute(){
        return route('admin.clients.delete', $this->id);
    }

    public function getEditUrlAttribute(){
        return route('admin.clients.edit', $this->id);
    }

    public function getSaveUrlAttribute(){
        return route('admin.contacts.store');
    }
}