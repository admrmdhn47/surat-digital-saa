<?php

namespace Tests\Feature;

use Tests\TestCase;

class LetterFaviconTest extends TestCase
{
    public function test_favicon_metadata_and_asset_files_exist_and_are_non_empty(): void
    {
        $paths = [
            'favicon.ico',
            'images/favicon.png',
            'images/favicon-16x16.png',
            'images/favicon-32x32.png',
            'images/favicon-48x48.png',
            'images/favicon-192x192.png',
            'images/apple-touch-icon.png',
        ];

        foreach ($paths as $relativePath) {
            $fullPath = public_path($relativePath);
            $this->assertFileExists($fullPath);
            $this->assertGreaterThan(0, filesize($fullPath), "Favicon file {$relativePath} should not be empty.");
        }

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('name="theme-color" content="#F8F5EF"', false);
        $response->assertSee('rel="icon"', false);
        $response->assertSee('rel="apple-touch-icon"', false);
        $response->assertSee('favicon.ico', false);
        $response->assertSee('images/favicon-48x48.png', false);
        $response->assertSee('images/favicon-32x32.png', false);
        $response->assertSee('images/favicon-192x192.png', false);
        $response->assertSee('images/apple-touch-icon.png', false);
    }
}
