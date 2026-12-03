<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Find the app folder: next to the web root (recommended), inside it, or its parent.
$appPath = null;
foreach ([__DIR__.'/../everwell-app', __DIR__.'/everwell-app', __DIR__.'/..'] as $candidate) {
    if (is_file($candidate.'/vendor/autoload.php') && is_file($candidate.'/bootstrap/app.php')) {
        $appPath = $candidate;
        break;
    }
}
if ($appPath === null) {
    http_response_code(503);
    exit('Site setup is not finished: the everwell-app folder (with its vendor folder) was not found next to or inside this folder. See DEPLOY.md.');
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $appPath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appPath.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $appPath.'/bootstrap/app.php';

$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
