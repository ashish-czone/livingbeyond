<?php

namespace App\Http\Controllers\Frontend\Beyond\Users;

use App\Http\Controllers\FrontendController;
use Beyond\Users\Models\User;
use Beyond\Users\Services\EpilogueService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class EpilogueController extends FrontendController
{
    protected $_epilogueService;

    public function __construct(EpilogueService $epilogueService)
    {
        $this->_epilogueService =   $epilogueService;
    }

    public function index()
    {
        $user = User::findOrFail(\Auth::id());
        $file = $this->_epilogueService->generateEpilogueOfUser($user->id);

        echo $file;
    }

    public function download(Request $request)
    {
        if($request->input('path')){
            return response()->download($request->input('path'));
        }
    }
}