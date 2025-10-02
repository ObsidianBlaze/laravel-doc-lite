<?php

namespace ObsidianBlaze\LaravelDocLite\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;

class GenerateDocsCommand extends Command
{
    protected $signature = 'docs:generate {--clear : Clear previously recorded test data before generating}';

    protected $description = 'Generate API documentation from recorded test data.';

    public function handle()
    {
        $storagePath = storage_path('framework/'.config('doc-lite.storage_filename', 'docs.json'));
        $outputPath = public_path(config('doc-lite.output_path', 'docs/index.html'));

        if ($this->option('clear')) {
            if (File::exists($storagePath)) {
                File::delete($storagePath);
                $this->info('Cleared previously recorded documentation data.');
            }
        }

        if (!File::exists($storagePath)) {
            $this->error(' No documentation data found. Run your tests with ->recordForDocs() first.');
            $this->line(' Make sure you have tests with: ->recordForDocs()');
            return 1;
        }

        $data = json_decode(File::get($storagePath), true);
        if (empty($data)) {
            $this->warn(' Documentation data is empty. No HTML file was generated.');
            $this->line(' Run tests that use ->recordForDocs() to capture API data.');
            return 0;
        }

        // Group endpoints by URI for better organization
        $endpoints = collect($data)->sortBy('uri')->groupBy(function($item) {
            return strtok($item['uri'], '?'); // Group by URI without query params
        })->all();

        $view = View::make('doc-lite::index', ['endpoints' => $endpoints]);
        $html = $view->render();

        File::ensureDirectoryExists(dirname($outputPath));
        File::put($outputPath, $html);

        $this->info(' Successfully generated API documentation!');
        $this->line(' File location: <comment>'.url(config('doc-lite.output_path', 'docs/index.html')).'</comment>');

        // Better route checking with clear error messages
        $this->checkAndDisplayRouteInfo();

        $this->line('');
        $this->line(' To view your documentation:');
        $this->line('   1. Run: <comment>php artisan serve</comment>');
        $this->line('   2. Visit: <comment>'.url(config('doc-lite.output_path', 'docs/index.html')).'</comment>');

        return 0;
    }

    /**
     * Check if the documentation route is available and display appropriate message
     */
    protected function checkAndDisplayRouteInfo(): void
    {
        $routeEnabled = config('doc-lite.route.enabled', true);
        $routePrefix = config('doc-lite.route.prefix', '/docs-lite');

        if (!$routeEnabled) {
            $this->line('️  Route access: <comment>Disabled in config</comment>');
            $this->line('   Enable it in config/doc-lite.php or set DOC_LITE_ROUTE_ENABLED=true in .env');
            return;
        }

        try {
            // Check if route exists by name
            if (Route::has('doc-lite.index')) {
                $routeUrl = route('doc-lite.index', [], false);
                $this->line(' Route access: <comment>'.$routeUrl.'</comment>');
            } else {
                $this->line('  Route access: <comment>Route not registered in console context</comment>');
                $this->line('   You can still access the file directly at the URL above');
            }
        } catch (\Exception $e) {
            $this->line('Route access: <comment>Not available in console commands</comment>');
            $this->line('   The route will be available when your application handles web requests');
        }
    }
}