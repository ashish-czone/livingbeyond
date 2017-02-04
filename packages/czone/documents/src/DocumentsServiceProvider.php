<?php
namespace Czone\Documents;

use Illuminate\Support\ServiceProvider;

class DocumentsServiceProvider extends ServiceProvider
{
    public function boot()
    {

        $this->app->router->group(['namespace' => 'Czone\Documents\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });
        $this->loadMigrationsFrom(__DIR__.'/Migrations');
        $this->loadViewsFrom(__DIR__.'/Views', 'documents');
    }
    public function register()
    {

    }
}