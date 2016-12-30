<?php namespace Czone\Admin\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Guard;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class AdminAuthenticate {


    public function handle($request, Closure $next)
    {


        if(\Auth::check())
        {
            return $next($request);
        }
        else
        {

            return view('auth.login')->withErrors('You are not logged in');
        }

    }
}
