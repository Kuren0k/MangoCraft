<?php

namespace App\Controllers;

use App\Interfaces\PostRepositoryInterface;
use App\Views\FrontView;
use Laminas\Diactoros\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class FrontController
{
    private PostRepositoryInterface $postRepository;
    private FrontView $front_view;

    public function __construct(PostRepositoryInterface $repository, FrontView $front_view)
    {
        $this->postRepository = $repository;
        $this->front_view = $front_view;
    }

    private function responseWrapper(string $str): ResponseInterface
    {
        $response = new Response();
        $response->getBody()->write($str);
        return $response;
    }


    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $html = $this->front_view->homePage();
        return $this->responseWrapper($html);
    }


    public function about(ServerRequestInterface $request): ResponseInterface
    {
        $data = $this->loadJson('about');


        $html = $this->front_view->render('front/pages/about.html.twig', $data);

        return $this->responseWrapper($html);
    }


    public function gym(ServerRequestInterface $request): ResponseInterface
    {
        $data = $this->loadJson('gym');

        $html = $this->front_view->gym(
            $data['title'],
            $data['images'],
            $data['description']
        );

        return $this->responseWrapper($html);
    }


    public function trainers(ServerRequestInterface $request): ResponseInterface
    {
        $data = $this->loadJson('trainers');

        $html = $this->front_view->trainers(
            $data['trainers'],
            $data['title'],
            $data['description']
        );

        return $this->responseWrapper($html);
    }


    public function schedule(ServerRequestInterface $request): ResponseInterface
    {
        $data = $this->loadJson('schedule');

        $html = $this->front_view->schedule(
            $data['table'],
            $data['title'],
            $data['description']
        );

        return $this->responseWrapper($html);
    }


    public function pricing(ServerRequestInterface $request): ResponseInterface
    {
        $data = $this->loadJson('pricing');

        $html = $this->front_view->pricing(
            $data['plans'],
            $data['title'],
            $data['description']
        );

        return $this->responseWrapper($html);
    }


    public function blog(ServerRequestInterface $request): ResponseInterface
    {
        $posts = $this->postRepository->all();
        $html = $this->front_view->blog($posts);
        return $this->responseWrapper($html);
    }

    public function showPost(ServerRequestInterface $request, array $args): ResponseInterface
    {
        $id = (int)$args['id'];
        $post = $this->postRepository->find($id);

        if (!$post) {
            return $this->responseWrapper($this->front_view->error404());
        }

        $html = $this->front_view->article($post);
        return $this->responseWrapper($html);
    }


    private function loadJson(string $page): array
    {
        $path = ROOT_PATH . "/data/{$page}.json";

        if (!file_exists($path)) {
            return [];
        }

        return json_decode(file_get_contents($path), true);
    }
}