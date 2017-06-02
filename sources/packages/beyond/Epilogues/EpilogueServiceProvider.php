<?php

namespace Beyond\Epilogues;

use Beyond\Epilogues\Policies\EpiloguePolicy;
use Beyond\Epilogues\Models\Epilogue;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class EpilogueServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__ . '/migrations');

        Gate::policy(Epilogue::class, EpiloguePolicy::class);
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
