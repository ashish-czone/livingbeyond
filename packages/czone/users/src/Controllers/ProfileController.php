<?php
namespace Czone\Users\Controllers;

use App\Http\Controllers\Controller;
use Czone\Media\Services\MediaService;
use Czone\Users\Models\User;
use Request;

class ProfileController extends Controller
{
    protected $_mediaService;

    public function __construct(MediaService $mediaService){

        $this->_mediaService = $mediaService;
    }

    public function index(){

        $user = \Auth::user();

        return view('users::myprofile', compact('user'));
    }

    public function edit(){

        $user = \Auth::user();

        return view('users::edit_profile', compact('user'));
    }

    public function update(){

        $request = Request::all();
        $request['uploadable_id'] = \Auth::id();
        $request['uploadable_type'] = User::class;
        $request['collection'] = 'avatar';
        $request['created_by'] = \Auth::id();
        $request['file_path'] = $request['file'];
        $request['meta_data'] = '';
        $response = $this->_mediaService->addFile($request);
        $redirectUrl = route('myProfile');
        return response()->json(['success' => 1, 'redirectUrl' => $redirectUrl]);
    }
}