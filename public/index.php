<?php
declare(strict_types=1);


ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);


require dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Router;
use App\Controllers\PageController;


if (empty($_SERVER['HTTP_HOST']) || $_SERVER['HTTP_HOST'] === 'localhost') {
    $_SERVER['HTTP_HOST'] = 'IronGym';
}
$_SERVER['HTTPS'] = 'off'; // если хочешь https — поставь 'on'


$router = new Router();
$pc = new PageController();


$router->get('/', fn() => $pc->home());


$router->get('/page/{slug}', fn($slug) => $pc->page($slug));


$router->get('/blog', fn() => $pc->blogIndex());
$router->get('/blog/page/{n}', fn($n) => $pc->blogIndex((int)$n));
$router->get('/post/{slug}', fn($slug) => $pc->post($slug));


$router->get('/sitemap.xml', fn() => include __DIR__ . '/sitemap.xml.php');
$router->get('/robots.txt', fn() => readfile(__DIR__ . '/robots.txt'));


$router->dispatch();
