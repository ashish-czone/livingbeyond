<?php

namespace Czone\Users\Middleware;
use Closure;
use Illuminate\Contracts\Auth\Guard;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Czone\Authentication\Models\Role;

class CheckPermissions
{

    public function handle($request, Closure $next, $action)
    {
        if(call_user_func([$this, $action], $request)){
            return $next($request);
        }else{
            //throw new UnauthorizedException('Unauthorized Access');
            App::abort(401, 'Not authenticated');
        }
    }

    private function hasPermission($request)
    {
      //  Role::hasPermission();

    }


}
