<?php
namespace Beyond\Documents;

use Beyond\Documents\Models\Document;
use Beyond\Documents\Policies\DocumentPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Event;
use Beyond\Documents\Events\DocumentShareEvent;
use Beyond\Documents\Listners\DocumentShareEventListener;

class DocumentsServiceProvider extends ServiceProvider
{
    public function boot()
    {


        $this->loadMigrationsFrom(__DIR__ . '/migrations');

       // $this->loadViewsFrom(__DIR__ . '/views', 'documents');

        Gate::policy( Document::class, DocumentPolicy::class);

        Event::listen(\Beyond\Documents\Events\DocumentShareEvent::class,
            \Beyond\Documents\Listners\DocumentShareEventListener::class
        );

        $this->mergeConfigFrom(
            __DIR__.'/Config/document_config.php', 'document_config'
        );


    }

    public function register()
    {

    }


}