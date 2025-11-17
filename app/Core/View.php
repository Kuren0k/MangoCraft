<?php
namespace App\Core;

class View {
    public static function render(string $view, array $data = []): string {
        $settings = require dirname(__DIR__, 2) . '/config/settings.php';
        $viewsPath = $settings['paths']['views'];

        $layout = "{$viewsPath}/layout.php";
        $viewFile = "{$viewsPath}/{$view}.php";

        if (!is_file($viewFile)) {
            throw new \RuntimeException("View not found: {$view}");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        include $viewFile;
        $content = ob_get_clean();

        ob_start();
        include $layout;
        return ob_get_clean();
    }
}
