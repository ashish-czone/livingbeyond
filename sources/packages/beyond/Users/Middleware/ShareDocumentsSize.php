<?php

namespace Beyond\Users\Middleware;

use View;
use Closure;
use Beyond\Documents\Services\DocumentService;


class ShareDocumentsSize {

    public function handle($request, Closure $next)
    {
        View::share('filesize', DocumentService::getSizeOfUserDocuments(\Auth::id()));
        View::share('allowed_filesize', config('document_config.user_allowed_file_size'));
        return $next($request);
    }
}
