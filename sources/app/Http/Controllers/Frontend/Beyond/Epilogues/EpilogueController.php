<?php

namespace App\Http\Controllers\Frontend\Beyond\Epilogues;

use App\Http\Controllers\FrontendController;
use Beyond\Epilogues\Models\Epilogue;
use Beyond\Users\Models\User;
use Beyond\Epilogues\Services\EpilogueService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Cookie;

class EpilogueController extends FrontendController
{
    protected $_epilogueService;

    public function __construct(EpilogueService $epilogueService)
    {
        $this->_epilogueService =   $epilogueService;
    }

    public function demo(User $user)
    {
        echo $this->_epilogueService->generateEpilogueOfUser($user->id, 'HTML');
        dd();
    }

    public function index()
    {
        $epilogue   =   $this->_epilogueService->generateEpilogueOfUser(\Auth::id());
        Cookie::queue(Cookie::make('downloadStarted', 1, 1));
        return response()->download($epilogue->path.DIRECTORY_SEPARATOR.$epilogue->filename);
    }

    public function download($code)
    {
        $epilouge   =   Epilogue::where('code', '=', $code)
                                //->where('processed', '=', 1)
                                ->first();
        if($epilouge)
        {
            return response()->download($epilouge->path.DIRECTORY_SEPARATOR.$epilouge->filename);
        }

        //return response()->json(['success'=>0, 'message'=>'Invalid link']);
        return redirect()->route('home');
    }
}