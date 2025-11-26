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
$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

require_once '../config/settings.php';

$router = require ROOT_PATH . '/app/bootstrap.php';

$request = Laminas\Diactoros\ServerRequestFactory::fromGlobals(
    $_SERVER, $_GET, $_POST, $_COOKIE, $_FILES
);


$router->map('GET', '/', 'App\Controllers\FrontController::index');
$router->get('/blog', 'App\Controllers\FrontController::blog');
$router->get('/post/{id}', 'App\Controllers\FrontController::showPost');

$router->get('/gym', 'App\Controllers\FrontController::gym');
$router->get('/trainers', 'App\Controllers\FrontController::trainers');
$router->get('/schedule', 'App\Controllers\FrontController::schedule');
$router->get('/pricing', 'App\Controllers\FrontController::pricing');
$router->get('/about', 'App\Controllers\FrontController::about');


$router->get('/login', 'App\Controllers\AuthController::showLoginForm');
$router->post('/login', 'App\Controllers\AuthController::login');
$router->get('/logout', 'App\Controllers\AuthController::logout');


$router->get('/admin', 'App\Controllers\AdminController::index');
$router->get('/admin/edit/{page}', 'App\Controllers\AdminController::editPage');
$router->post('/admin/save/{page}', 'App\Controllers\AdminController::savePage');
$router->post('/admin/upload-image', 'App\Controllers\AdminController::uploadImage');

$response = $router->dispatch($request);


(new Laminas\HttpHandlerRunner\Emitter\SapiEmitter)->emit($response);