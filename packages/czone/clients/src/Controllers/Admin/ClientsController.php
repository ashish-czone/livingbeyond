<?php
namespace Czone\Clients\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Clients\Events\ClientCreatedEvent;
use Czone\Clients\Models\Client;
use Czone\Clients\Models\Clients;
use Czone\Users\Models\User;
use Czone\Clients\Services\ClientsService;
use Czone\Clients\Requests\ClientsRequests;
use Request;
use Validator;

class ClientsController extends Controller
{
    private $types=array("Company","Individual");
    protected $_clientsService=NULL;
    public $result=array('data'=>array(),'result'=>0);

    public function __construct(ClientsService $clientsService){

        $this->_clientsService = $clientsService;
    }

    public function index()
    {
        $title="Clients";
        $types=\GuzzleHttp\json_encode($this->types);
        $saveUrl = route('admin.clients.save');
        $clients=$this->_clientsService->getClients();
        return view('clients::Admin.index',compact('title','types','saveUrl','clients'));
    }

    public function save(ClientsRequests $request)
    {
        $id=$this->_clientsService->addClient($request);
        if($id)
        {
            $clients=$this->_clientsService->getClients();
            $this->result=array('data'=>array('clients'=>$clients),'result'=>1);
            $users=User::select('id', 'name')
            ->whereRaw("admin=1")
            ->get();
            $client=$this->_clientsService->getClientById($id);
            foreach($users as $user)
            {
                event(new ClientCreatedEvent($user,['User.name'=>$user->name,'Client.name'=>$client->name]));
            }

        }
        return response()->json($this->result);
    }

    public function edit(Client $client)
    {
        $this->result=array('data'=>array('client'=>$client),'result'=>1);
        return response()->json($this->result);
    }

    public function delete(Client $client)
    {
        if($this->_clientsService->deleteClient($client))
        {
            $clients=$this->_clientsService->getClients();
            $this->result=array('data'=>array('clients'=>$clients),'result'=>1);
        }
        return response()->json($this->result);
    }
}