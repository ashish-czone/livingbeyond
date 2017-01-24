<?php
namespace Czone\Contacts\Services;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Contacts\Models\Contact;
use Illuminate\Http\Request;

class ContactsService
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function addContact(array $request)
    {
        $contact= new Contact;
        if(isset($request['id']) && ($request['id'] && $request['id']>0))
        {
            $contact= Contact::find($request['id']);
        }
        $contact->user_id=$request['user_id'];
        $contact->phone=$request['phone'];
        $contact->email=$request['email'];
        $contact->address=$request['address'];
        if($contact->save())
        {
            return 1;
        }
        return 0;
    }
}