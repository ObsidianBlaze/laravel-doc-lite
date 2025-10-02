Laravel Doc Lite
A lightweight, test-driven API documentation generator for Laravel. Inspired by packages like Enlighten, but with a laser focus on explicitly chosen API tests, making it faster and simpler.

It works with both PHPUnit and Pest.

How It Works
This package provides a recordForDocs() method that you can chain onto your HTTP test assertions. When your tests run, any response that has this method chained will have its request and response data captured.

You then run an artisan command to generate a beautiful, single-page HTML documentation file from this captured data.

Installation
composer require your-vendor/laravel-doc-lite --dev

Next, publish the configuration file:

php artisan vendor:publish --tag="doc-lite-config"

This will create a config/doc-lite.php file in your project.

Usage
The workflow is simple:

Write your API feature tests as you normally would.

On the test assertions for endpoints you want to document, chain the ->recordForDocs() method.

Run your tests.

Generate the documentation.

Step 1: Write and Tag Your Test
In your Pest or PHPUnit test, add ->recordForDocs() to the end of a test response.

Pest Example:

// tests/Feature/Api/ProductTest.php

test('it can fetch a list of products', function () {
// Arrange: Create some products
Product::factory()->count(3)->create();

    // Act & Assert
    $response = getJson('/api/products');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'data')
        ->recordForDocs(); // <-- This is the magic!
});

test('it can create a product', function() {
$productData = [
'name' => 'New Awesome Gadget',
'price' => 19999, // in cents
];

    $response = postJson('/api/products', $productData, [
        'Authorization' => 'Bearer your-api-token'
    ]);

    $response->assertStatus(201)
        ->assertJsonFragment(['name' => 'New Awesome Gadget'])
        ->recordForDocs(); // <-- Document this endpoint too!
});

PHPUnit Example:

// tests/Feature/Api/ProductTest.php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
use RefreshDatabase;

    public function test_it_can_fetch_a_list_of_products()
    {
        Product::factory()->count(3)->create();

        $this->getJson('/api/products')
            ->assertStatus(200)
            ->assertJsonCount(3, 'data')
            ->recordForDocs(); // <-- Here it is
    }
}

Step 2: Run Your Tests
Run your full test suite. This will capture the data and save it to a temporary file in storage/framework/.

php artisan test

Step 3: Generate the Documentation
After your tests have run, use the docs:generate artisan command.

php artisan docs:generate

This command reads the captured data and generates a static HTML file in public/docs/index.html (you can change this path in the config).

Step 4: View Your Docs
You can now view your documentation in two ways:

Visit the route set up by the package, typically http://your-app.test/docs-lite.

Open the generated file directly at public/docs/index.html.

Configuration
You can customize the package's behavior in config/doc-lite.php:

enabled: A master switch to turn the recording on or off.

storage_filename: The name of the intermediate JSON file.

output_path: The location of the final HTML file (relative to public).

route.enabled: Whether to register the docs-viewing route.

route.prefix: The URL prefix for viewing the docs.