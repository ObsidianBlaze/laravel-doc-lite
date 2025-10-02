<?php

namespace ObsidianBlaze\LaravelDocLite;  // Changed from DocLite

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Testing\TestResponse;
use Pest\TestSuite;

class DocGenerator
{
    protected string $storagePath;

    public function __construct()
    {
        $this->storagePath = storage_path('framework/'.config('doc-lite.storage_filename', 'docs.json'));
    }

    /**
     * Extract details from the test response and save them.
     *
     * @param TestResponse $response
     * @return void
     */
    public function generate(TestResponse $response): void
    {
        $testName = $this->getTestName();
        $request = $response->baseRequest;

        $entry = [
            'test_name' => $testName,
            'method' => $request->getMethod(),
            'uri' => $request->getPathInfo(),
            'request' => $this->formatRequest($request),
            'response' => $this->formatResponse($response),
            'timestamp' => now()->toIso8601String(),
        ];

        $this->storeEntry($entry);
    }

    /**
     * Attempts to get the current running test name from Pest or PHPUnit.
     *
     * @return string
     */
    private function getTestName(): string
    {
        // For Pest
        if (class_exists(TestSuite::class) && TestSuite::getInstance()->test) {
            return TestSuite::getInstance()->test->name;
        }

        // For PHPUnit - Updated to use Laravel 9+ approach
        if (app()->bound('test-case')) {
            $testCase = app('test-case');
            return $testCase->getName();
        }

        // Fallback
        $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
        foreach ($backtrace as $trace) {
            if (str_starts_with($trace['function'] ?? '', 'test')) {
                return $trace['function'];
            }
        }

        return 'Unnamed Test';
    }

    /**
     * Format the request data for storage.
     *
     * @param Request $request
     * @return array
     */
    protected function formatRequest(Request $request): array
    {
        return [
            'headers' => Arr::except($request->headers->all(), ['cookie']),
            'query' => $request->query(),
            'body' => $request->json()->all() ?: $request->all(), // Handle form data too
        ];
    }

    /**
     * Format the response data for storage.
     *
     * @param TestResponse $response
     * @return array
     */
    protected function formatResponse(TestResponse $response): array
    {
        return [
            'status' => $response->getStatusCode(),
            'headers' => $response->headers->all(),
            'body' => $response->json() ?: $response->getContent(), // Handle non-JSON responses
        ];
    }

    /**
     * Store the generated entry in the JSON file.
     *
     * @param array $entry
     */
    protected function storeEntry(array $entry): void
    {
        $entries = $this->loadExistingEntries();

        // Use URI and Method as a unique key to replace old entries
        $key = $entry['method'] . ' ' . $entry['uri'];
        $entries[$key] = $entry;

        File::ensureDirectoryExists(dirname($this->storagePath)); // Ensure directory exists
        File::put($this->storagePath, json_encode(array_values($entries), JSON_PRETTY_PRINT));
    }

    /**
     * Load existing entries from the storage file.
     *
     * @return array
     */
    protected function loadExistingEntries(): array
    {
        if (!File::exists($this->storagePath)) {
            return [];
        }

        $content = File::get($this->storagePath);
        $decoded = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return [];
        }

        // Re-key the array for easy replacement
        return collect($decoded)->keyBy(function ($item) {
            return $item['method'] . ' ' . $item['uri'];
        })->toArray();
    }
}