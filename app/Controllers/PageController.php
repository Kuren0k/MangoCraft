<?php
namespace App\Controllers;

use App\Core\View;
use App\Core\Util;
use App\Services\FrontMatter;
use App\Services\Markdown;

class PageController {
    private array $settings;
    private string $contentPath;

    public function __construct() {
        $this->settings = require dirname(__DIR__, 2) . '/config/settings.php';
        $this->contentPath = $this->settings['paths']['content'];
        date_default_timezone_set($this->settings['site']['timezone']);
    }

    public function home(): string {
        return $this->renderMarkdown('pages/home.md', 'home', [
            'title' => 'Iron Gym — Сила. Выносливость. Результат.'
        ]);
    }

    public function page(string $slug): string {
        $file = "{$this->contentPath}/pages/{$slug}.md";
        if (!is_file($file)) {
            http_response_code(404);
            return View::render('page', [
                'notFound' => true,
                'title' => '404 — Страница не найдена'
            ]);
        }

        return $this->renderMarkdown("pages/{$slug}.md", 'page');
    }

    public function blogIndex(int $page = 1): string {
        $dir = "{$this->contentPath}/posts";
        $items = [];

        foreach (glob("$dir/*.md") as $path) {
            [$meta, $body] = FrontMatter::parse(file_get_contents($path));
            $slug = basename($path, '.md');
            $items[] = [
                'slug' => $slug,
                'title' => $meta['title'] ?? $slug,
                'excerpt' => mb_substr(strip_tags(Markdown::toHtml($body)), 0, 180) . '…',
                'date' => $meta['date'] ?? date('Y-m-d', filemtime($path))
            ];
        }

        usort($items, fn($a, $b) => strcmp($b['date'], $a['date']));
        $per = $this->settings['site']['items_per_page'];
        $total = max(1, ceil(count($items) / $per));
        $page = max(1, min($page, $total));
        $slice = array_slice($items, ($page - 1) * $per, $per);

        return View::render('post_list', [
            'items' => $slice,
            'page' => $page,
            'total' => $total,
            'base' => Util::baseUrl(),
            'settings' => $this->settings
        ]);
    }

    public function post(string $slug): string {
        $file = "{$this->contentPath}/posts/{$slug}.md";
        if (!is_file($file)) {
            http_response_code(404);
            return View::render('page', [
                'notFound' => true,
                'title' => '404 — Пост не найден'
            ]);
        }

        return $this->renderMarkdown("posts/{$slug}.md", 'post');
    }

    private function renderMarkdown(string $path, string $view, array $extraMeta = []): string {
        $file = "{$this->contentPath}/{$path}";
        if (!is_file($file)) {
            http_response_code(404);
            return View::render('page', ['notFound' => true, 'title' => '404']);
        }

        [$meta, $body] = FrontMatter::parse(file_get_contents($file));


        foreach (['title', 'description'] as $key) {
            if (isset($meta[$key]) && is_array($meta[$key])) {
                $meta[$key] = implode(' ', $meta[$key]);
            }
        }

        $html = Markdown::toHtml($body);

        return View::render($view, [
            'meta' => array_merge(['title' => $meta['title'] ?? 'Iron Gym'], $extraMeta, $meta),
            'html' => $html,
            'base' => Util::baseUrl(),
            'settings' => $this->settings
        ]);
    }
}
