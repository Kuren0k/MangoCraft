<?php
namespace App\Controllers;

class AdminController {
    private array $settings;
    public function __construct() {
        $this->settings = require dirname(__DIR__, 2) . '/config/settings.php';
        session_start();
    }

    private function isAuth(): bool {
        return !empty($_SESSION[$this->settings['admin']['session_key']]);
    }

    private function csrfToken(): string {
        $key = $this->settings['admin']['csrf_key'];
        if (empty($_SESSION[$key])) $_SESSION[$key] = bin2hex(random_bytes(16));
        return $_SESSION[$key];
    }

    private function checkCsrf(): void {
        $key = $this->settings['admin']['csrf_key'];
        if (($_POST['csrf'] ?? '') !== ($_SESSION[$key] ?? '')) {
            http_response_code(403);
            exit('CSRF failed');
        }
    }

    public function handle(): void {
        $action = $_GET['a'] ?? 'index';

        if ($action === 'logout') {
            session_destroy();
            header('Location: ?'); exit;
        }

        if ($this->isAuth()) {
            if ($action === 'save') $this->save();
            $this->dashboard();
        } else {
            if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
                $this->login();
            } else {
                $this->loginForm();
            }
        }
    }

    private function login(): void {
        $login = $_POST['login'] ?? '';
        $pass = $_POST['password'] ?? '';
        $this->checkCsrf();
        $cfg = $this->settings['admin'];

        if ($login === $cfg['login'] && password_verify($pass, $cfg['password_hash'])) {
            $_SESSION[$cfg['session_key']] = true;
            header('Location: ?'); exit;
        }
        $error = 'Неверные учётные данные';
        include $this->settings['paths']['views'] . '/admin/login.php';
    }

    private function loginForm(): void {
        $error = null;
        include $this->settings['paths']['views'] . '/admin/login.php';
    }

    private function dashboard(): void {
        $root = $this->settings['paths']['content'];
        $pages = glob($root . '/pages/*.md');
        $posts = glob($root . '/posts/*.md');
        $csrf = $this->csrfToken();
        include $this->settings['paths']['views'] . '/admin/editor.php';
    }

    private function save(): void {
        $this->checkCsrf();
        $path = $_POST['path'] ?? '';
        $content = $_POST['content'] ?? '';

        $contentRoot = $this->settings['paths']['content'];
        $real = realpath($path) ?: '';
        if (!$real || !str_starts_with($real, realpath($contentRoot))) {
            http_response_code(400); exit('Bad path');
        }
        file_put_contents($real, $content);
        header('Location: ?saved=1'); exit;
    }
}
