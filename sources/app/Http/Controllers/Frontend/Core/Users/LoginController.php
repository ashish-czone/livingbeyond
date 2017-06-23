<?php

namespace App\Http\Controllers\Frontend\Core\Users;


use App\Http\Controllers\FrontendController;
use Czone\Core\Users\Requests\LoginRequest;
use Request;
use Czone\Core\Users\Models\User;
use Auth;
use Redirect;
use Czone\Core\Media\Models\Media;
use Illuminate\Support\Facades\Session;

class LoginController extends FrontendController
{

    public function index()
    {
        if (\Auth::check()) {
            return Redirect::route('home');
        }
        return view('core.users.login');
    }

    public function login(LoginRequest $loginRequest)
    {
        $request = Request::all();
        $user = new User();
        $result = $user->login($request);
        if ($result['status'] == 'success'){

            dd(route('logout'), Session::pull('url.intended'));

            $redirect_url = route('logout')==Session::pull('url.intended')?route('myProfile'):Session::pull('url.intended', route('myProfile'));

            $response = ['success' => 1, 'redirect_url' => $redirect_url, 'user' => Auth::user()];
        } else {
            $response = ['success' => 0,'message' => [$result['message']]];
        }

        return response()->json($response);
    }

    private function getProfilepic()
    {
        $pic    =   NULL;
        $profilepic = Media::select('file_path','thumbnails')
            ->where('uploadable_id', '=', \Auth::id())
            ->where('uploadable_type', '=', \Beyond\Users\Models\User::class)
            ->where('collection', '=', 'avatar')->first();

        if($profilepic){
            $thumbnails = json_decode($profilepic->thumbnails);
             $pic    =   !is_null($thumbnails) ? $thumbnails->SMALL_IMAGE : $profilepic->file_path;
        }
        return $pic;
    }

    public function logout()
    {
        session(['avatar' => NULL ]);
        session(['notify' => NULL ]);

        Session::forget('url.intented');

        Auth::logout();
        if(defined('CALLED_VIA_API')){
            $redirect_url = route('home');
            $response = ['success' => 1, 'redirectUrl' => $redirect_url];
            return response()->json($response);
        }else{
            return Redirect::route('home');
        }
    }
}