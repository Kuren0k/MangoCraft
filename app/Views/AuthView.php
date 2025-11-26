<?php

namespace App\Views;

use Twig\Environment;

class AuthView
{
    private Environment $twig;

    public function __construct(Environment $twig)
    {
        $this->twig = $twig;
    }

    public function renderLogin(bool $error): string
    {
        return $this->twig->render("back/auth/login.html.twig", [
            'error' => $error
        ]);
    }
}