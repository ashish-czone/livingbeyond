<?php
namespace Czone\Users\Controllers;

use App\Http\Controllers\Controller;
use Czone\Media\Services\MediaService;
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
        $response = $this->_mediaService->addFile($request);
        return response()->json(['success' => 1]);
    }
}