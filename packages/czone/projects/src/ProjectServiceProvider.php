<?php namespace Czone\Projects;

use Czone\Projects\Models\Project;
use Illuminate\Support\Facades\Gate;
use Czone\Projects\Policies\ProjectPolicy;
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

        $this->loadViewsFrom(__DIR__.'/views', 'projects');

        Gate::policy(Project::class, ProjectPolicy::class);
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
