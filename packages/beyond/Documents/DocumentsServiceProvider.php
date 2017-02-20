<?php
namespace Beyond\Documents;

use Beyond\Documents\Models\Document;
use Beyond\Documents\Policies\DocumentPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;


class DocumentsServiceProvider extends ServiceProvider
{
    public function boot()
    {


        $this->loadMigrationsFrom(__DIR__ . '/migrations');

       // $this->loadViewsFrom(__DIR__ . '/views', 'documents');

        Gate::policy( Document::class, DocumentPolicy::class);


    }

    public function register()
    {

    }


}