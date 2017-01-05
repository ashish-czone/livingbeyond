<?php namespace Czone\Admin\Middleware;

use Closure;
use Czone\Authorization\Models\UserRoles;
use Illuminate\Contracts\Auth\Guard;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Auth;
use Redirect;


class AdminAuthenticate {


    protected $auth;

    /**
     * Create a new filter instance.
     *
     * @param  Guard  $auth
     * @return void
     */
    public function __construct(Guard $auth)
    {
        $this->auth = $auth;
    }


    public function handle($request, Closure $next)
    {


        if (Auth::check() && session()->get('Admin'))
        {
            return $next($request);
        }
        return Redirect::route('admin.login');

    }
}
