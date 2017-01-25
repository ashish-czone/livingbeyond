<?php
namespace Czone\Contacts\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Contacts\Models\Contact;
use Czone\Users\Models\User;
use Czone\Contacts\Services\ContactsService;
use Request;
use Validator;

class ContactsController extends Controller
{
    protected $_contactsService;
    public $result=array('data'=>array(),'result'=>0);

    public function __construct(ContactsService $contactsService){

        $this->_contactsService = $contactsService;
    }

    public function index()
    {
        $user_id = \Auth::id();
        $saveUrl = route('admin.contacts.store');

        $users=User::all();
        //$contacts=Contact::all();
        $contacts=$this->_contactsService->getContacts();
        if(1){
            return view('contacts::admin.index',compact('saveUrl','users','contacts'));
        }else{
            throw new AuthorizationException('You are not authorized');
        }
    }

    public function store($id=NULL)
    {
        $request = Request::all();

        $validationRules = Contact::$validationRules;

        $validator = Validator::make($request, $validationRules, Contact::$validationMessages);

        if ($validator->passes())
        {
            if($this->_contactsService->addContact($request))
            {
                //$contacts=Contact::all();
                $contacts=$this->_contactsService->getContacts();
                $this->result=array('data'=>array('contacts'=>$contacts),'result'=>1);
            }
        }

        return response()->json($this->result);

    }//end of function

    public function delete(int $id)
    {

        if($this->_contactsService->deleteContact($id))
        {
            $contacts=$this->_contactsService->getContacts();
            $this->result=$this->result=array('data'=>array('contacts'=>$contacts),'result'=>1);
        }
        return response()->json($this->result);
    }

    public function edit(int $id)
    {
        $contact=$this->_contactsService->getContactById($id);
        $this->result=array('data'=>array('contact'=>$contact),'result'=>1);
        return response()->json($this->result);
    }

}
