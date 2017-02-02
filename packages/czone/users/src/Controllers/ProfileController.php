<?php
namespace Czone\Users\Controllers;

use App\Http\Controllers\Controller;
use Czone\Media\Services\MediaService;
use Czone\Users\Models\User;
use Czone\Users\Services\UserService;
use Request;
use Config;
use Czone\Users\Events\BirthdayReminderEvent;

class ProfileController extends Controller
{
    protected $_mediaService;
    protected $_userService;

    public function __construct(MediaService $mediaService, UserService $userService){

        $this->_mediaService = $mediaService;
        $this->_userService = $userService;
    }

    public function index(){

        $users = User::select('id', 'name', 'email', 'mobile', 'device_token')
            ->whereNotNull('last_logged_in')
            ->get()
        ;

        foreach($users as $user){

            event(new BirthdayReminderEvent($user, []));
        }

        $user = $this->_userService->getUserById(\Auth::id());

        return view('users::myprofile', compact('user'));
    }

    public function edit(){

        $user = $this->_userService->getUserById(\Auth::id());
        if($user->thumbnails){
            $user->thumbnails = json_decode($user->thumbnails);
        }


        return view('users::edit_profile', compact('user'));
    }

    public function update(){

        $request = Request::all();
        $request['uploadable_id'] = \Auth::id();
        $request['uploadable_type'] = User::class;
        $request['collection'] = 'avatar';
        $request['created_by'] = \Auth::id();

        if($request['file']){
            $thumbnailConfig = Config::get('users.thumbnails.profile');
            $this->_mediaService->addFile($request, $thumbnailConfig);
        }

        $redirectUrl = route('myProfile');
        return response()->json(['success' => 1, 'redirectUrl' => $redirectUrl]);
    }

    public function deleteProfileImage(){

        $request['uploadable_id'] = \Auth::id();
        $request['uploadable_type'] = User::class;
        $request['collection'] = 'avatar';

        $this->_mediaService->deleteImage($request);
        return response()->json(['success' => 1]);
    }
}