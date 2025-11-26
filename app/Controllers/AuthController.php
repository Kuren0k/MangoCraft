<?php

namespace App\Controllers;

use App\Views\AuthView;
use Laminas\Diactoros\Response;
use Laminas\Diactoros\Response\RedirectResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class AuthController
{
    private AuthView $authView;

    public function __construct(AuthView $authView)
    {
        $this->authView = $authView;
    }

    public function showLoginForm(ServerRequestInterface $request): ResponseInterface
    {
        if (isset($_SESSION['username'])) {
            return new RedirectResponse('/admin');
        }

        $error = isset($_GET['error']);

        return $this->send(
            $this->authView->renderLogin($error)
        );
    }

    private function send(string $html): ResponseInterface
    {
        $r = new Response();
        $r->getBody()->write($html);
        return $r;
    }

    public function login(ServerRequestInterface $request): ResponseInterface
    {
        $p = $request->getParsedBody();

        $user = $p['username'] ?? null;
        $pass = $p['password'] ?? null;

        if ($user === "admin" && $pass === "admin") {
            $_SESSION['username'] = $user;
            return new RedirectResponse('/admin');
        }

        return new RedirectResponse('/login?error=1');
    }

    public function logout(ServerRequestInterface $request): ResponseInterface
    {
        unset($_SESSION['username']);
        return new RedirectResponse('/login');
    }
}