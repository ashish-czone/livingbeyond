<?php
namespace App\Http\Controllers\Frontend\Core\Users;

use App\Http\Controllers\FrontendController;
use Czone\Core\Media\Services\MediaService;
use Czone\Core\Users\Models\User;
use Czone\Core\Users\Services\UserService;
use Request;
use Config;
use Validator;
use Czone\Core\Users\Events\BirthdayReminderEvent;
use Illuminate\Support\Facades\Auth;

class ProfileController extends FrontendController
{
    protected $_mediaService;
    protected $_userService;

    public function __construct(MediaService $mediaService, UserService $userService){
        parent::__construct();
        $this->_mediaService = $mediaService;
        $this->_userService = $userService;
    }

    public function index(){
//dd(public_path('storage'.DIRECTORY_SEPARATOR.'uploads/343696988c5489d5179c3befdda5d004.jpeg'));

        $user = $this->_userService->getUserById(\Auth::id());
        return view('core.users.myprofile', compact('user'));
    }

    public function edit(){

        $user = $this->_userService->getUserById(\Auth::id());
        if($user->thumbnails){
            $user->thumbnails = json_decode($user->thumbnails);
        }

        return view('core.users.edit_profile', compact('user'));
    }

    public function update(){

        $request = Request::all();

        //-----Saurabh
        $user = User::findOrFail($request['id']);

        Validator::extend('old_password', function($field, $value, $parameters)
        {
           return  \Hash::check($value, Auth::user()->password);
        });

        $validator = Validator::make($request, [
            'oldpassword' => $request['password']!='' ? 'old_password|required' : 'old_password',
            'password'  => $request['oldpassword']!='' ? 'required|confirmed|min:5' : 'confirmed|min:5',
        ], ['oldpassword.required' => 'Current password is required',
            'oldpassword.old_password' => 'Invalid current password',
            'password.required' => 'Password is required',
            'password.confirmed' => 'Confirm password is not matched with password'
        ])->validate();

        if($request['password'] && $request['oldpassword'])
        {
            $request['password'] = \Hash::make(@$request['password']);
        }
        else{
            unset($request['password']);
        }

        //-----Saurabh


        $user->fill($request);
        $user->save();

        $request['uploadable_id'] = \Auth::id();
        $request['uploadable_type'] = User::class;
        $request['collection'] = 'avatar';
        $request['created_by'] = \Auth::id();

        if(!empty($request['file']) && !is_string($request['file'])){
            $thumbnailConfig = Config::get('core.users.thumbnails.profile');
            $mobj = $this->_mediaService->addMedia($request, $thumbnailConfig);
            session(['avatar' => $mobj->file_path]);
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