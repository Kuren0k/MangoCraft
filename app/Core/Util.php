<?php
namespace App\Core;

class Util {
    public static function baseUrl(): string {
        static $base = null;
        if ($base !== null) return $base;

        $settingsPath = dirname(__DIR__, 2) . '/config/settings.php';
        $settings = is_file($settingsPath) ? require $settingsPath : [];


        if (!empty($settings['site']['base_url'])) {
            return $base = rtrim((string)$settings['site']['base_url'], '/');
        }


        $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $scriptDir = str_replace('\\', '/', dirname($script));
        $root = preg_replace('#/public$#', '', (string)$scriptDir);


        $scheme = (string)$scheme;
        $host = (string)$host;
        $root = (string)$root;

        if (in_array($root, ['.', '/', '\\'], true)) {
            $root = '';
        }

        try {
            $base = rtrim($scheme . '://' . $host . $root, '/');
        } catch (\Throwable $e) {

            $base = 'http://localhost:8000';
        }

        return $base;
    }

    public static function e(string $v): string {
        return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function slugify(string $text): string {
        $text = mb_strtolower(trim($text));
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = trim($text, '-');
        $text = preg_replace('~[^-\w]+~', '', $text);
        return $text ?: 'n-a';
    }
}
