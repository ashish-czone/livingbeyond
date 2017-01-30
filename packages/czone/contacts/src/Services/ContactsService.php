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
        //dd($request);
        if(isset($request['id']) && $request['id'])
        {
            // @UPDATE
            $contact= Contact::find($request['id']);
            $contact->updated_by=\Auth::id();
            //created by not requried to set here
        }
        else
        {
            // @CREATE
            $contact->created_by=\Auth::id();
            $contact->updated_by=\Auth::id();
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

    public function getContacts()
    {
        $query = Contact::select('contacts.id','contacts.user_id','contacts.phone','contacts.email','contacts.address','users.name')->join('users', 'users.id', '=', 'contacts.user_id')->orderBy('id', 'desc');

        $result = $query->get();

        return $result;
    }

    public function getContactById(int $contact_id)
    {
        $query = Contact::select('contacts.id','contacts.user_id','contacts.phone','contacts.email','contacts.address')->where('contacts.id', '=', $contact_id);

        $result = $query->get();

        return $result;
    }

    public function deleteContact(int $contact_id){

        $contact = Contact::findOrFail($contact_id);
        $contact->delete();
        return 1;
    }
}