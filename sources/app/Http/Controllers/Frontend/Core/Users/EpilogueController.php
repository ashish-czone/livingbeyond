<?php

namespace App\Http\Controllers\Frontend\Core\Users;

use App\Http\Controllers\FrontendController;
use Beyond\Users\Models\User;

class EpilogueController extends FrontendController
{
    public function index(User $user)
    {
        //dd($user);
    }
}