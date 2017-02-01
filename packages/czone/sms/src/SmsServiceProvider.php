<?php namespace Czone\Sms;

use Config;
use Illuminate\Support\ServiceProvider;

class SmsServiceProvider extends ServiceProvider {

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
        $this->mergeConfigFrom(
            __DIR__.'/config/sms.php', 'sms'
        );

        $this->mergeConfigFrom(
            __DIR__.'/config/nexmo.php', 'nexmo'
        );

        $gateway = Config::get('sms.gateway');
        $view    = Config::get('sms.view');
        $this->app->bind('sms', '\Czone\Sms\Sms');

        //$this->app->bind('\Czone\Sms\Gateways\SmsGatewayInterface','\Czone\Sms\Gateways\\'.ucfirst($gateway).'Gateway');

        $this->app->bind('\Czone\Sms\Gateways\SmsGatewayInterface','\Czone\Sms\Gateways\NexmoGateway');
        $this->app->bind('\Czone\Sms\SmsViewInterface','\Czone\Sms\Sms'.$view.'View');
    }


    public function boot(){

        $this->app->router->group(['namespace' => 'Czone\Sms\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });

        $this->publishes([
            __DIR__.'/views/sms' => base_path('resources/views/sms'),
            __DIR__.'/config/config.php' => base_path('config/sms.php'),
        ]);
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
