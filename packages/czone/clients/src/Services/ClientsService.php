<?php

namespace Czone\Clients\Services;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Clients\Models\Client;
use Illuminate\Http\Request;

class ClientsService
{
    public function addClient($request)
    {
        $client= new Client;
        //dd($request);
        if(isset($request['id']) && $request['id'])
        {
            // @UPDATE
            $client= Client::findOrFail($request['id']);
            $client->updated_by=\Auth::id();
            //created by not requried to set here
        }
        else
        {
            // @CREATE
            $client->created_by=\Auth::id();
            $client->updated_by=\Auth::id();
        }
        $client->name           =   $request['name'];
        $client->phone          =   $request['phone'];
        $client->contact_person =   $request['contact_person'];
        $client->email          =   $request['email'];
        $client->website        =   $request['website'];
        $client->address        =   $request['address'];
        $client->office_address =   $request['office_address'];
        $client->type           =   $request['type'];
        $client->reffrence      =   $request['reffrence'];
        if($client->save())
        {
            return $client->id;
        }
        return 0;
    }

    public function getClients()
    {
        return Client::all();
       /* $query = Client::select('id','name','phone','contact_person','email','website','address','office_address','type','reffrence')->orderBy('id', 'desc');

        $result = $query->get();

        return $result;*/
    }

    public function getClientById($id=0)
    {
        return Client::findOrFail($id);
    }

    public function deleteClient(Client $client)
    {
        return $client->delete();
    }
}