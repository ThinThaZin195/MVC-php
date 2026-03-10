<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/core/bootstrap.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/functions.php';
$router = new Router();
require_once __DIR__ . '/routes.php';
$uri = parse_url(trim($_SERVER['REQUEST_URI'], '/'), PHP_URL_PATH);

$router->direct($uri, $_SERVER['REQUEST_METHOD']);
