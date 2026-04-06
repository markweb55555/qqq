<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
*/

if (!file_exists(__DIR__.'/../vendor/autoload.php')) {
    http_response_code(500);
    echo '<!DOCTYPE html><html><head><title>VisionSOP AI - Installation Required</title>';
    echo '<style>body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;display:flex;justify-content:center;align-items:center;min-height:100vh;margin:0;background:#f1f5f9;color:#1e293b;}';
    echo '.card{background:#fff;border-radius:12px;padding:40px;max-width:600px;box-shadow:0 4px 6px -1px rgb(0 0 0/0.1);text-align:center;}';
    echo 'h1{color:#2563eb;margin-bottom:8px;}code{background:#f1f5f9;padding:2px 8px;border-radius:4px;font-size:14px;}';
    echo 'ol{text-align:left;line-height:2;}.step{background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:16px;margin:8px 0;font-family:monospace;font-size:13px;text-align:left;}</style></head>';
    echo '<body><div class="card">';
    echo '<h1>VisionSOP AI</h1>';
    echo '<p style="color:#64748b;margin-bottom:24px;">Installation required before first use</p>';
    echo '<p>Dependencies have not been installed yet. Run these commands in your terminal:</p>';
    echo '<div class="step">composer install</div>';
    echo '<div class="step">cp .env.example .env</div>';
    echo '<div class="step">php artisan key:generate</div>';
    echo '<div class="step">php artisan migrate --seed</div>';
    echo '<div class="step">php artisan storage:link</div>';
    echo '<p style="margin-top:16px;color:#64748b;font-size:14px;">See <code>README.md</code> for the full installation guide.</p>';
    echo '</div></body></html>';
    exit(1);
}

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Check If .env File Exists
|--------------------------------------------------------------------------
*/

if (!file_exists(__DIR__.'/../.env')) {
    http_response_code(500);
    echo '<!DOCTYPE html><html><head><title>VisionSOP AI - Configuration Required</title>';
    echo '<style>body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;display:flex;justify-content:center;align-items:center;min-height:100vh;margin:0;background:#f1f5f9;color:#1e293b;}';
    echo '.card{background:#fff;border-radius:12px;padding:40px;max-width:600px;box-shadow:0 4px 6px -1px rgb(0 0 0/0.1);text-align:center;}';
    echo 'h1{color:#2563eb;}code{background:#f1f5f9;padding:2px 8px;border-radius:4px;font-size:14px;}';
    echo '.step{background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:16px;margin:8px 0;font-family:monospace;font-size:13px;text-align:left;}</style></head>';
    echo '<body><div class="card">';
    echo '<h1>VisionSOP AI</h1>';
    echo '<p style="color:#64748b;margin-bottom:24px;">Environment configuration missing</p>';
    echo '<p>Create your <code>.env</code> file:</p>';
    echo '<div class="step">cp .env.example .env<br>php artisan key:generate</div>';
    echo '<p style="margin-top:16px;color:#64748b;font-size:14px;">Then configure your database, AI keys, and payment settings in <code>.env</code></p>';
    echo '</div></body></html>';
    exit(1);
}

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
