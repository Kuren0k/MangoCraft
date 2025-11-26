<?php

namespace App\Views;

use Twig\Environment;

class FrontView
{
    public Environment $twig;

    public function __construct(Environment $twig)
    {
        $this->twig = $twig;
    }


    public function homePage(): string
    {
        return $this->twig->render('front/pages/index.html.twig');
    }


    public function render(string $template, array $data): string
    {
        return $this->twig->render($template, [
            'page' => $data
        ]);
    }


    public function gym(string $title, array $images, string $description): string
    {
        return $this->twig->render('front/pages/gym.html.twig', [
            'page' => [
                'title' => $title,
                'images' => $images,
                'description' => $description
            ]
        ]);
    }


    public function trainers(array $trainers, string $title, string $description): string
    {
        return $this->twig->render('front/pages/trainers.html.twig', [
            'page' => [
                'trainers' => $trainers,
                'title' => $title,
                'description' => $description
            ]
        ]);
    }





    public function pricing(array $plans, string $title, string $description): string
    {
        return $this->twig->render('front/pages/pricing.html.twig', [
            'page' => [
                'plans' => $plans,
                'title' => $title,
                'description' => $description
            ]
        ]);
    }


    public function blog($posts): string
    {
        return $this->twig->render('front/pages/blog.html.twig', [
            'posts' => $posts
        ]);
    }

    public function article($post): string
    {
        return $this->twig->render('front/pages/single-page.html.twig', [
            'post' => $post
        ]);
    }

    public function error404(): string
    {
        return $this->twig->render('front/pages/page-404.html.twig');
    }
}