<?php

namespace App\Controllers;

use App\Views\AdminView;
use Laminas\Diactoros\Response;
use Laminas\Diactoros\Response\RedirectResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class AdminController
{
    private AdminView $adminView;

    public function __construct(AdminView $adminView)
    {
        $this->adminView = $adminView;
    }

    private function requireLogin(): ?ResponseInterface
    {
        if (!isset($_SESSION['username'])) {
            return new RedirectResponse('/login');
        }
        return null;
    }

    private function send(string $html): ResponseInterface
    {
        $response = new Response();
        $response->getBody()->write($html);
        return $response;
    }

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        if ($r = $this->requireLogin()) return $r;

        return $this->send($this->adminView->renderDashboard());
    }

    public function editPage(ServerRequestInterface $request, array $args): ResponseInterface
    {
        if ($r = $this->requireLogin()) return $r;

        $page = $args['page'];
        $file = ROOT_PATH . "/data/$page.json";

        if (!file_exists($file)) file_put_contents($file, "{}");

        $json = json_decode(file_get_contents($file), true);

        return $this->send(
            $this->adminView->renderEditor($page, $json, isset($_GET['saved']))
        );
    }

    public function savePage(ServerRequestInterface $request, array $args): ResponseInterface
    {
        $page = $args['page'];
        $file = ROOT_PATH . "/data/$page.json";

        $data = $request->getParsedBody();

        file_put_contents(
            $file,
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        return new RedirectResponse("/admin/edit/$page?saved=1");
    }

}