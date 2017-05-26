<?php

namespace App\Http\Controllers\Frontend\Beyond\Users;

use App\Http\Controllers\FrontendController;
use Beyond\Users\Models\User;
use Beyond\Users\Services\EpilogueService;

class EpilogueController extends FrontendController
{
    protected $_epilogueService;

    public function __construct(EpilogueService $epilogueService)
    {
        $this->_epilogueService =   $epilogueService;
    }

    public function index(User $user)
    {
        $file   =     $this->_epilogueService->generateEpilogueOfUser($user->id);
        return response()->download($file);
    }
}