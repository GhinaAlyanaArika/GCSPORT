<?php

use Illuminate\Http\Request;

// Filesystem Vercel read-only: semua yang perlu ditulis Laravel dialihkan ke /tmp.
foreach (['framework/views', 'framework/cache/data', 'framework/sessions', 'logs', 'app'] as $d) {
    $p = '/tmp/storage/' . $d;
    if (! is_dir($p)) {
        @mkdir($p, 0777, true);
    }
}
putenv('APP_PACKAGES_CACHE=/tmp/packages.php');
putenv('APP_SERVICES_CACHE=/tmp/services.php');
putenv('APP_CONFIG_CACHE=/tmp/config.php');
putenv('APP_ROUTES_CACHE=/tmp/routes.php');
putenv('APP_EVENTS_CACHE=/tmp/events.php');
putenv('VIEW_COMPILED_PATH=/tmp/storage/framework/views');
$_ENV['APP_PACKAGES_CACHE'] = '/tmp/packages.php';
$_ENV['APP_SERVICES_CACHE'] = '/tmp/services.php';
$_ENV['VIEW_COMPILED_PATH'] = '/tmp/storage/framework/views';

define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath('/tmp/storage');

$app->handleRequest(Request::capture());