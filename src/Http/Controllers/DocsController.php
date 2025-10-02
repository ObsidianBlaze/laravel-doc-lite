<?php

namespace ObsidianBlaze\LaravelDocLite\Http\Controllers;  // Updated namespace

use Illuminate\Support\Facades\File;

class DocsController
{
    public function index()
    {
        $path = public_path(config('doc-lite.output_path', 'docs/index.html'));

        if (!File::exists($path)) {
            return abort(404, 'Documentation file not found. Please run `php artisan docs:generate`.');
        }

        return File::get($path);
    }
}