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
        Mail::send('beyond.epilogue.epilogue_mail', ['actionText' => 'Your Epilogue', 'actionUrl'=>route('user.download_epilogue').'?path='.$file, 'level'=>'default'], function ($message) use ($user) {
            $message->to($user->email, Null)
                ->subject('LIVING BEYOND – EPILOGUE');
        });
    }

    public function download(Request $request)
    {
        if($request->input('path')){
            return response()->download($request->input('path'));
        }
    }
}