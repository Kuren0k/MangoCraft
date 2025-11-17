<?php
namespace App\Services;

class Markdown {
    public static function toHtml(string $md): string {
        // Нормализуем переносы строк
        $md = str_replace(["\r\n", "\r"], "\n", $md);

        // Поддержка код-блоков ```
        $md = preg_replace_callback('/```(.*?)```/s', function ($m) {
            return '<pre><code>' . htmlspecialchars($m[1], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</code></pre>';
        }, $md);

        // Заголовки
        $md = preg_replace('/^###### (.*)$/m', '<h6>$1</h6>', $md);
        $md = preg_replace('/^##### (.*)$/m', '<h5>$1</h5>', $md);
        $md = preg_replace('/^#### (.*)$/m', '<h4>$1</h4>', $md);
        $md = preg_replace('/^### (.*)$/m', '<h3>$1</h3>', $md);
        $md = preg_replace('/^## (.*)$/m', '<h2>$1</h2>', $md);
        $md = preg_replace('/^# (.*)$/m', '<h1>$1</h1>', $md);

        // Жирный / курсив
        $md = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $md);
        $md = preg_replace('/\*(.+?)\*/s', '<em>$1</em>', $md);

        // Ссылки [текст](url)
        $md = preg_replace('/\[(.*?)\]\((.*?)\)/', '<a href="$2">$1</a>', $md);

        // Списки
        $md = preg_replace('/(?:^|\n)\- (.*)(?=\n|$)/', "\n<li>$1</li>", $md);
        $md = preg_replace('/(<li>.*<\/li>)(?:\n<li>.*<\/li>)+/s', '<ul>$0</ul>', $md);

        // Разрешаем полноценный HTML внутри .md
        // Ничего не фильтруем, просто оборачиваем текст без тегов в <p>
        $lines = array_map('trim', explode("\n", $md));
        $html = '';
        foreach ($lines as $line) {
            if ($line === '') continue;

            // если строка уже HTML — не трогаем
            if (preg_match('#^<(/?[a-zA-Z0-9!])#', $line)) {
                $html .= $line . "\n";
            } else {
                $html .= "<p>{$line}</p>\n";
            }
        }

        return $html;
    }
}
