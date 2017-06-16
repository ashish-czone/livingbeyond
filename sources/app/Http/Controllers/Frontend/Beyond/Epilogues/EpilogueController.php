<?php

namespace App\Http\Controllers\Frontend\Beyond\Epilogues;

use App\Http\Controllers\FrontendController;
use Beyond\Epilogues\Models\Epilogue;
use Beyond\Users\Models\User;
use Beyond\Epilogues\Services\EpilogueService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class EpilogueController extends FrontendController
{
    protected $_epilogueService;

    public function __construct(EpilogueService $epilogueService)
    {
        $this->_epilogueService =   $epilogueService;
    }

    public function demo()
    {
        echo $this->_epilogueService->generateEpilogueOfUser(81, 'HTML');
        dd();
    }

    public function index()
    {
        //echo $this->_epilogueService->generateEpilogueOfUser(81);
        //dd();
        //$user = User::findOrFail(\Auth::id());
        //$requestRegistered = $this->_epilogueService->registerLinkToGenerateEpilogueOfUser($user->id);

        /*Mail::send('beyond.epilogue.epilogue_mail', ['actionText' => 'Your Epilogue', 'actionUrl'=>route('user.download_epilogue', $file->code), 'level'=>'default'], function ($message) use ($user) {
            $message->to($user->email, Null)
                ->subject('LIVING BEYOND – EPILOGUE');
        });*/

        //return response()->json($requestRegistered?['success'=>1, 'message'=>'Request registered, We will send epilogue link with in one hour to registered mail id.']:['success'=>0, 'message'=>'Some thing went wrong, please try again.']);

        $epilogue   =   $this->_epilogueService->generateEpilogueOfUser(\Auth::id());

        return response()->download($epilogue);
        //return response()->json(['success'=>1, 'epilogue'=>$epilogue]);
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