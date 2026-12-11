<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
if (str_starts_with($uri, '/storage/')) {
    $archivo = __DIR__ . '/../storage/app/public/' . substr($uri, 9);
    if (is_file($archivo)) {
        $mime = mime_content_type($archivo) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($archivo));
        readfile($archivo);
        exit;
    }
}

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
