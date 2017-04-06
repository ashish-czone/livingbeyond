<?php

namespace Beyond\Consultants;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Beyond\Consultants\Models\Consultant;
use Beyond\Consultants\Policies\ConsultantsPolicies;

class ConsultantsServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__ . '/migrations');
        Gate::policy(Consultant::class, ConsultantsPolicies::class);
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
