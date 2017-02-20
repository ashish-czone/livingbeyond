<?php
namespace Czone\Core\Theme\Middleware;

use View;


class SetArea
{
    public function handle($request, \Closure $next, $area)
    {
        $theme = config('theme.areas.'.$area);
        View::addLocation(realpath(base_path('resources/'.$area.'/'.$theme.'/views')));

        return $next($request);
    }
}
