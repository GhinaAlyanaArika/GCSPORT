<?php
// Entry point Vercel: filesystem Vercel read-only, jadi storage Laravel dialihkan ke /tmp.
foreach (['framework/views','framework/cache','framework/sessions','logs','app'] as $d) {
    $p = '/tmp/storage/' . $d;
    if (! is_dir($p)) { @mkdir($p, 0777, true); }
}
putenv('VIEW_COMPILED_PATH=/tmp/storage/framework/views');
$_ENV['VIEW_COMPILED_PATH'] = '/tmp/storage/framework/views';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath('/tmp/storage');
$app->useBootstrapPath(__DIR__ . '/../bootstrap');

$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/../public/index.php';
