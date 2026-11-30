<?php

namespace Tests\Feature;

use Tests\TestCase;

class VercelConfigTest extends TestCase
{
    public function test_vercel_container_configuration_files_are_valid_and_safe(): void
    {
        $vercelJsonPath = base_path('vercel.json');
        $dockerfilePath = base_path('Dockerfile');
        $caddyfilePath = base_path('Caddyfile');
        $dockerignorePath = base_path('.dockerignore');

        $this->assertFileExists($vercelJsonPath);
        $this->assertFileExists($dockerfilePath);
        $this->assertFileExists($caddyfilePath);
        $this->assertFileExists($dockerignorePath);
        $this->assertFileExists(base_path('VERCEL_DEPLOYMENT_GUIDE.md'));
        $this->assertFileDoesNotExist(base_path('api/index.php'));

        $config = json_decode(file_get_contents($vercelJsonPath), true);
        $this->assertIsArray($config);
        $this->assertSame('container', $config['framework']);
        $this->assertArrayNotHasKey('functions', $config);

        $dockerfile = file_get_contents($dockerfilePath);
        $this->assertStringContainsString('FROM node:22-alpine AS assets', $dockerfile);
        $this->assertStringContainsString('FROM composer:2 AS vendor', $dockerfile);
        $this->assertStringContainsString('FROM dunglas/frankenphp:1-php8.4-alpine', $dockerfile);
        $this->assertStringContainsString('variables_order = "EGPCS"', $dockerfile);
        $this->assertStringContainsString('COPY Caddyfile /etc/frankenphp/Caddyfile', $dockerfile);
        $this->assertStringContainsString('CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile", "--adapter", "caddyfile"]', $dockerfile);
        $this->assertStringContainsString('npm run build', $dockerfile);
        $this->assertStringContainsString('APP_ENV=production', $dockerfile);
        $this->assertStringContainsString('APP_DEBUG=false', $dockerfile);
        $this->assertStringNotContainsString('APP_KEY=', $dockerfile);

        $caddyfile = file_get_contents($caddyfilePath);
        $this->assertStringContainsString('auto_https off', $caddyfile);
        $this->assertStringContainsString(':{$PORT:80}', $caddyfile);
        $this->assertStringContainsString('root * /app/public', $caddyfile);
        $this->assertStringContainsString('php_server', $caddyfile);
        $this->assertStringContainsString('X-Robots-Tag "noindex, nofollow"', $caddyfile);

        $dockerignore = file_get_contents($dockerignorePath);
        $this->assertStringContainsString('.env', $dockerignore);
        $this->assertStringContainsString('/vendor', $dockerignore);
        $this->assertStringContainsString('public/images/foto 1.png', $dockerignore);

        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Disallow: /', $robots);

        // Pastikan file asli lokal milik user tidak dihapus
        $this->assertFileExists(public_path('images/foto 1.png'));
        $this->assertFileExists(public_path('audio/letter-music.mp3'));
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
