<?php

namespace App\Views;

use Twig\Environment;

class AdminView
{
    private Environment $twig;

    public function __construct(Environment $twig)
    {
        $this->twig = $twig;
    }

    public function renderDashboard(): string
    {
        return $this->twig->render("back/pages/dashboard.html.twig");
    }

    public function renderEditor(string $page, array $data, bool $saved): string
    {
        return $this->twig->render("back/pages/edit.html.twig", [
            'page_name' => $page,
            'data'      => $data,
            'saved'     => $saved
        ]);
    }
}