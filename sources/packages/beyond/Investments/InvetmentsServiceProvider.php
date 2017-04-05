<?php

namespace Beyond\Investments;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Beyond\Investments\Models\Investment;
use Beyond\Investments\Policies\InvestmentsPolicies;

class InvetmentsServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__ . '/migrations');
        Gate::policy(Investment::class, InvestmentsPolicies::class);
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
