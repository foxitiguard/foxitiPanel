<?php
declare(strict_types=1);

$basePath = dirname(__DIR__);
require $basePath . '/vendor/autoload.php';

use FoxitiPortal\Core\Application;
use FoxitiPortal\Core\Config;
use FoxitiPortal\Core\Container;
use FoxitiPortal\Core\Database;
use FoxitiPortal\Core\ErrorHandler;
use FoxitiPortal\Core\Logger;
use FoxitiPortal\Core\Router;
use FoxitiPortal\Core\View;

$app = new Application($basePath);
$config = Config::load($basePath . '/config');
$app->setConfig($config);

View::init($basePath . '/resources/views');

$logger = new Logger($basePath . '/storage/logs');
new ErrorHandler($logger);

$container = new Container();
$container->set('config', fn() => $config, true);
$container->set('logger', fn() => $logger, true);
$container->set('db', function ($c) {
    return new Database($c->get('config')['database'] ?? []);
}, true);

// Phase 11: Initialize Module Manager
$moduleManager = new \FoxitiPortal\Core\Module\ModuleManager($basePath . '/app/Modules', $container->get('db'));
$moduleManager->loadAll();
$container->set('module_manager', fn() => $moduleManager, true);

$router = new Router();

$webRoutes = require $basePath . '/routes/web.php';
$webRoutes($router);

$apiRoutes = require $basePath . '/routes/api.php';
$apiRoutes($router);

// Phase 13: Security Hardening — security headers and HTTPS enforcement
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Content-Security-Policy: default-src \'self\'; script-src \'self\' \'unsafe-inline\'; style-src \'self\' \'unsafe-inline\'; img-src \'self\' data:');

if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')) {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
}

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
