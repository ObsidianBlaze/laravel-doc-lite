<?php

return [
    /**
     * Master switch to enable or disable the documentation generator.
     */
    'enabled' => env('DOC_LITE_ENABLED', true),

    /**
     * The filename for the intermediate JSON file that stores test data.
     * This will be stored in storage/framework/.
     */
    'storage_filename' => 'docs.json',

    /**
     * The path where the final HTML documentation will be generated.
     * This path is relative to the `public` directory.
     */
    'output_path' => 'docs/index.html',

    /**
     * Configuration for the route to view the generated documentation.
     */
    'route' => [
        'enabled' => env('DOC_LITE_ROUTE_ENABLED', true),
        'prefix' => env('DOC_LITE_ROUTE_PREFIX', '/docs-lite'),
    ],
];