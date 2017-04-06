<?php

namespace Beyond\Users\Middleware;

use View;
use Closure;
use Beyond\Documents\Services\DocumentService;


class ShareDocumentsSize {

    public function handle($request, Closure $next)
    {
        $size   =   DocumentService::getSizeOfUserDocuments(\Auth::id());
        View::share('filesize', $size['occupied']);
        View::share('allowed_filesize', $size['allowed']);
        return $next($request);
    }
}
