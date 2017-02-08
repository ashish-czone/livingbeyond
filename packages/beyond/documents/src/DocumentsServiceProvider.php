<?php
namespace Beyond\Documents;

use Beyond\Documents\Models\Document;
use Beyond\Documents\Policies\DocumentPolicies;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Czone\Menu\Models\Menu;

class DocumentsServiceProvider extends ServiceProvider
{
    public function boot()
    {

        $this->app->router->group(['namespace' => 'Beyond\Documents\Controllers'],
            function(){
                require __DIR__ . '/routes.php';
            });

        $this->loadMigrationsFrom(__DIR__ . '/Migrations');

        $this->loadViewsFrom(__DIR__ . '/Views', 'documents');

        Gate::policy( Document::class, DocumentPolicies::class);

        $menu_items = self::menu();
        Menu::addItems($menu_items);
    }

    public function register()
    {

    }

    protected function menu()
    {

        $menu_array = array(
            array(
                'title' => 'Documents',
                'route_alias' => 'documents',
                'route_url' => route('admin.documents.index'),
                'icon' => 'fa-book',
                'children' => array(
                ),
            ),
        );
        return $menu_array;
    }
}