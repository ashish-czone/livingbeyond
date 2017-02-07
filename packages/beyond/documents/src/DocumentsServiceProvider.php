<?php
namespace Beyond\Documents;

use Beyond\Documents\Models\Document;
use Beyond\Documents\Policies\DocumentPolicies;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class DocumentsServiceProvider extends ServiceProvider
{
    public function boot()
    {

        $this->app->router->group(['namespace' => 'Beyond\Documents\Controllers'],
            function(){
                require __DIR__ . '/routes.php';
            });

        $this->loadMigrationsFrom(__DIR__ . '/Migrations');

        $this->loadViewsFrom(__DIR__ . '/Views', 'documents');

        Gate::policy( Document::class, DocumentPolicies::class);
    }

    public function register()
    {

    }
}