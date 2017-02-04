<?php namespace Czone\Projects;

use Illuminate\Support\ServiceProvider;

class ProjectServiceProvider extends ServiceProvider {

    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {

    }


    public function boot(){

        $this->app->router->group(['namespace' => 'Czone\Projects\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });


    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [

        ];
    }

}
