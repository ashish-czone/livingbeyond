<?php

namespace Beyond\Finclosure;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Beyond\Finclosure\Models\FinancialAccount;
use Beyond\Finclosure\Policies\FinclosurePolicies;

class FinclosureServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__ . '/migrations');
        Gate::policy(FinancialAccount::class, FinclosurePolicies::class);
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
