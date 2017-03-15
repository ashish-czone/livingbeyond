<?php namespace Czone\Pms\Projects;

use Czone\Pms\Projects\Models\Project;
use Illuminate\Support\Facades\Gate;
use Czone\Pms\Projects\Policies\ProjectPolicy;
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
