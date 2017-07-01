<?php
namespace App\Http\Controllers\Frontend\Core\Users;

use App\Http\Controllers\FrontendController;
use Czone\Core\Media\Models\Media;
use Czone\Core\Media\Services\MediaService;
use Czone\Core\Users\Models\User;
use Czone\Core\Users\Services\UserService;
use Beyond\Users\Services\UserService as BeyondUserService;
use Czone\Sales\Orders\Models\Order;
use Request;
use Config;
use Validator;
use Czone\Core\Users\Events\BirthdayReminderEvent;
use Illuminate\Support\Facades\Auth;
use Czone\Core\Users\Requests\ProfileUpdate;

class ProfileController extends FrontendController
{
    protected $_mediaService;
    protected $_userService;
    protected $_beyondUserService;

    public function __construct(MediaService $mediaService, UserService $userService, BeyondUserService $beyondUserService){
        parent::__construct();
        $this->_mediaService = $mediaService;
        $this->_userService = $userService;
        $this->_beyondUserService   =   $beyondUserService;
    }

    public function index(){
        $user = $this->_userService->getUserById(\Auth::id());
        $beyonduser = $this->_beyondUserService->getExtendedInfoById(\Auth::id());
        $revisitIntervals    =   $this->_beyondUserService->getRevisitIntervals();
        return view('core.users.myprofile', compact('user', 'beyonduser', 'revisitIntervals'));
    }

    public function edit(){

        $user = $this->_userService->getUserById(\Auth::id());
        if($user->thumbnails){
            $user->thumbnails = json_decode($user->thumbnails);
        }

        return view('core.users.edit_profile', compact('user'));
    }

    public function update(ProfileUpdate $request){
        $request    =   $request->all();

        //-----Saurabh

        $user = User::findOrFail($request['id']);

        Validator::extend('old_password', function($field, $value, $parameters)
        {
           return  \Hash::check($value, Auth::user()->password);
        });


            $validator = Validator::make($request, [
                'oldpassword' => !empty($request['password']) ? 'old_password|required' : 'old_password',
                'password'  => !empty($request['oldpassword']) ? 'required|confirmed|min:5' : 'confirmed|min:5',
            ], ['oldpassword.required' => 'Current password is required',
                'oldpassword.old_password' => 'Invalid current password',
                'password.required' => 'Password is required',
                'password.confirmed' => 'Confirm password is not matched with password'
            ])->validate();

            if(!empty($request['password']) && !empty($request['oldpassword']))
            {
                $request['password'] = \Hash::make(@$request['password']);
            }
            else{
               unset($request['password']);
            }


        if(!empty($request['imgfile'])){
            $request['uploadable_id'] = \Auth::id();
            $request['uploadable_type'] = User::class;
            $request['collection'] = 'avatar';
            $request['created_by'] = \Auth::id();
            $thumbnailConfig = Config::get('users.thumbnails.profile');
            $request['file']   =  $request['imgfile'];
            $mobj = is_numeric($request['media_id']) && $request['media_id'] ? $this->_mediaService->editMedia($request['media_id'], $request, $thumbnailConfig) : $this->_mediaService->addMedia($request, $thumbnailConfig);
            $thumbnails = json_decode($mobj->thumbnails);
            session(['avatar' => $thumbnails->SMALL_IMAGE]);
        }
        else{
            //---code to remove profile pic
            if(empty($request['profile_pic']) && !is_null($user->media()->first()))
            {
                $this->deleteProfileImage();
                session(['avatar' => 'uploads/default.png']);
            }
        }
        //-----Saurabh

        $user->fill($request);
        $user->save();

        $redirectUrl = route('myProfile');
        return response()->json(['success' => 1, 'redirectUrl' => $redirectUrl]);
    }

    public function deleteProfileImage(){

        /*$request['uploadable_id'] = \Auth::id();
        $request['uploadable_type'] = User::class;
        $request['collection'] = 'avatar';*/

        $media  =   Media::where('uploadable_id', '=', \Auth::id())
                            ->where('uploadable_type', '=', User::class)
                            ->where('collection', '=', 'avatar')
                            ->first();

        $this->_mediaService->deleteMedia($media->id);


        return response()->json(['success' => 1]);
    }
}