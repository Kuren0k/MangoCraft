<?php
declare(strict_types=1);
session_start();

use Dotenv\Dotenv;
use Whoops\Handler\PrettyPageHandler;
use Whoops\Run;

require '../vendor/autoload.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$whoops = new Run;
$whoops->pushHandler(new PrettyPageHandler);
$whoops->register();

// Загружаем переменные окружения из .env файла
$dotenv = Dotenv::createImmutable(dirname(__DIR__)); // dirname(__DIR__) указывает на корень проекта
$dotenv->load();

require_once '../config/settings.php';

$router   = require (ROOT_PATH.'/app/bootstrap.php');



$request = Laminas\Diactoros\ServerRequestFactory::fromGlobals(
    $_SERVER, $_GET, $_POST, $_COOKIE, $_FILES
);

$router->map('GET', '/', 'App\Controllers\FrontController::index');
$router->get('/blog', 'App\Controllers\FrontController::blog');
$router->get('/post/{id}', 'App\Controllers\FrontController::showPost');


$router->get('/login', 'App\Controllers\FrontController::showLoginForm');
$router->post('/login', 'App\Controllers\FrontController::checkLogin');

$router->get('/admin', 'App\Controllers\AdminController::index');

$router->get('/admin/pages', 'App\Controllers\AdminController::pagesList');
$router->get('/admin/page/{id}/edit', 'App\Controllers\AdminController::pageEdit');
$router->get('/admin/page/add', 'App\Controllers\AdminController::pageAdd');
$router->post('/admin/page/add', 'App\Controllers\AdminController::pageCreate');
$router->post('/admin/page/update', 'App\Controllers\AdminController::pageUpdate');



$response = $router->dispatch($request);

// send the response to the browser
(new Laminas\HttpHandlerRunner\Emitter\SapiEmitter)->emit($response);
