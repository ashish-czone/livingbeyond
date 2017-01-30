<?php

namespace Czone\Contacts\Models;
use Illuminate\Database\Eloquent\Model;
use Czone\Users\Models\User;

class Contact extends Model
{
    const PERMISSION_CAN_VIEW_CONTACTS = 'contacts.can_view_contact';
    const PERMISSION_CAN_ADD_CONTACTS = 'contacts.can_add_contact';
    const PERMISSION_CAN_EDIT_CONTACTS = 'contacts.can_edit_contact';
    const PERMISSION_CAN_DELETE_CONTACTS = 'contacts.can_delete_contact';

    protected $fillable = ['id', 'user_id', 'phone', 'email', 'address'];

    protected $appends = ['create_url', 'edit_url', 'save_url', 'delete_url', 'update_url'];

    public static $validationRules = [

        'user_id' => 'required|numeric|min:1',
        'phone' => 'required|min:10|numeric',
        'email'=>'required',
        'address'=>'required'

    ];

    public static $validationMessages = [
        'user_id.min' => 'Please select a user',
        'phone.required' => "Please enter 'phone/mobile'",
        'email.required'=>"Please enter your 'email'",
        'address.required'=>"Please enter your 'address'"
    ];

    public function getDeleteUrlAttribute(){
        return route('admin.contacts.delete', $this->id);
    }

    public function getEditUrlAttribute(){
        return route('admin.contacts.edit', $this->id);
    }

    public function getSaveUrlAttribute(){
        return route('admin.contacts.store');
    }

    public function getCreateUrlAttribute(){
        return route('admin.contacts.store');
    }

    public function getUpdateUrlAttribute(){
        return route('admin.contacts.store', ['subscription_id' => $this->id, 'XDEBUG_SESSION_START' => 1]);
    }

}