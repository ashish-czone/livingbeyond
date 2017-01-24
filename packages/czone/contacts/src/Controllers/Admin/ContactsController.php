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

    public function __construct(ContactsService $contactsService){

        $this->_contactsService = $contactsService;
    }

    public function index()
    {
        $user_id = \Auth::id();
        $saveUrl = route('admin.contacts.store');
        $users=User::all();
        $contacts=Contact::all();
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

        $result=array('data'=>array(),'result'=>0);

        if ($validator->passes())
        {
            if($this->_contactsService->addContact($request))
            {
                $saveUrl = route('admin.contacts.store');
                $users=User::all();
                $contacts=Contact::all();
                $result=array('data'=>array('users'=>$users,'contacts'=>$contacts),'result'=>1);
            }
        }
        return response()->json($result);

    }//end of function

}
