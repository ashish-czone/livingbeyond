<?php

namespace Czone\Ticket;

use Czone\Ticket\Models\Ticket;
use Czone\Ticket\Policies\TicketPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;


class TicketServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {


        Gate::policy(Ticket::class, TicketPolicy::class);


    }


    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {

    }


}
