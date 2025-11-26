<?php
declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\FrontController;

use App\Factories\PostFactory;
use App\Interfaces\PostFactoryInterface;
use App\Interfaces\PostRepositoryInterface;
use App\Repositories\JsonPostRepository;

use App\Views\AdminView;
use App\Views\AuthView;
use App\Views\FrontView;

use League\Route\Router;
use League\Route\Strategy\ApplicationStrategy;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$container = new League\Container\Container();


$container->add(Environment::class, function () {
    $loader = new FilesystemLoader(TEMPLATES_PATH);
    return new Environment($loader);
});


$container->add(FrontView::class)
    ->addArgument($container->get(Environment::class));

$container->add(AdminView::class)
    ->addArgument($container->get(Environment::class));

$container->add(AuthView::class)
    ->addArgument($container->get(Environment::class));


$container->add(PostFactoryInterface::class, PostFactory::class);

$container->add(PostRepositoryInterface::class, JsonPostRepository::class)
    ->addArgument($container->get(PostFactoryInterface::class));


$container->add(FrontController::class)
    ->addArgument($container->get(PostRepositoryInterface::class))
    ->addArgument($container->get(FrontView::class));

$container->add(AdminController::class)
    ->addArgument($container->get(AdminView::class));

$container->add(AuthController::class)
    ->addArgument($container->get(AuthView::class));


$twig = $container->get(Environment::class);
$twig->addGlobal('session', $_SESSION);


$strategy = (new ApplicationStrategy)->setContainer($container);
$router = (new Router)->setStrategy($strategy);

return $router;