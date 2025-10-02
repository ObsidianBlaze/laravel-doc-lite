<?php

namespace ObsidianBlaze\LaravelDocLite;

use ObsidianBlaze\LaravelDocLite\Commands\GenerateDocsCommand;
use ObsidianBlaze\LaravelDocLite\Http\Controllers\DocsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Testing\TestResponse;

class DocLiteServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerMacro();
        $this->registerRoutes();
        $this->registerCommands();
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'doc-lite');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/doc-lite.php' => config_path('doc-lite.php'),
            ], 'doc-lite-config');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/doc-lite'),
            ], 'doc-lite-views');
        }
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/doc-lite.php', 'doc-lite');

        $this->app->singleton(DocGenerator::class, function ($app) {
            return new DocGenerator();
        });
    }

    /**
     * Register the "recordForDocs" macro on the TestResponse class.
     */
    protected function registerMacro()
    {
        TestResponse::macro('recordForDocs', function () {
            /** @var TestResponse $this */
            if (config('doc-lite.enabled', true)) {
                app(DocGenerator::class)->generate($this);
            }
            return $this;
        });
    }

    /**
     * Register the routes to view the documentation.
     */
    protected function registerRoutes()
    {
        if (config('doc-lite.route.enabled', true)) {
            Route::group($this->routeConfiguration(), function () {
                Route::get('/', [DocsController::class, 'index'])->name('doc-lite.index');
            });
        }
    }

    /**
     * Get the route configuration.
     *
     * @return array
     */
    protected function routeConfiguration()
    {
        return [
            'prefix' => config('doc-lite.route.prefix'),
            'as' => 'doc-lite.',
        ];
    }

    /**
     * Register the console commands.
     */
    protected function registerCommands()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                GenerateDocsCommand::class,
            ]);
        }
    }
}