<?php
namespace App\Http\Middleware;

use Closure;

class ApiRequest {


    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        if(!defined('CALLED_VIA_API') && ($request->is('api/*') || stristr($request->getHost(), 'api.'))){
            define('CALLED_VIA_API', true);
        }
        return  $next($request);

    }

}
