<?php

namespace Tests\Feature;

use Tests\TestCase;

class VercelConfigTest extends TestCase
{
    public function test_vercel_configuration_files_are_valid_and_safe(): void
    {
        $vercelJsonPath = base_path('vercel.json');
        $this->assertFileExists($vercelJsonPath);
        $this->assertFileExists(base_path('api/index.php'));
        $this->assertFileExists(base_path('.vercelignore'));
        $this->assertFileExists(base_path('VERCEL_DEPLOYMENT_GUIDE.md'));

        $config = json_decode(file_get_contents($vercelJsonPath), true);
        $this->assertIsArray($config);
        $this->assertSame('npm run build', $config['buildCommand']);
        $this->assertSame('public', $config['outputDirectory']);
        $this->assertSame('vercel-php@0.8.0', $config['functions']['api/index.php']['runtime']);
        $this->assertSame('public/{audio,images}/**', $config['functions']['api/index.php']['excludeFiles']);
        $this->assertSame('production', $config['env']['APP_ENV']);
        $this->assertSame('false', $config['env']['APP_DEBUG']);
        $this->assertSame('cookie', $config['env']['SESSION_DRIVER']);
        $this->assertSame('array', $config['env']['CACHE_STORE']);
        $this->assertArrayNotHasKey('APP_KEY', $config['env']);

        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Disallow: /', $robots);

        $vercelIgnore = file_get_contents(base_path('.vercelignore'));
        $this->assertStringContainsString('.env', $vercelIgnore);
        $this->assertStringContainsString('/vendor', $vercelIgnore);
        $this->assertStringContainsString('public/images/foto 1.png', $vercelIgnore);
    }

    public function test_trusted_https_proxy_generates_https_asset_urls(): void
    {
        $response = $this->withServerVariables([
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->get('/');

        $response->assertStatus(200);
        $response->assertSee('https://localhost/build/assets/', false);
        $response->assertSee('https:\/\/localhost\/audio\/letter-music.mp3', false);
    }
}
