<?php
namespace App\Services;

class FrontMatter {
    /**
     * Парсер YAML-фронтматтера из Markdown.
     * Возвращает массив [мета, контент].
     */
    public static function parse(string $raw): array {
        $meta = [];
        $content = trim($raw);

        // Убираем BOM, если есть
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);

        // Ищем YAML между --- ... ---
        if (preg_match('/^---\s*\n(.*?)\n---\s*\n(.*)$/s', $raw, $m)) {
            $yaml = trim($m[1]);
            $content = trim($m[2]);

            foreach (preg_split('/\r?\n/', $yaml) as $line) {
                if (!str_contains($line, ':')) continue;
                [$k, $v] = array_map('trim', explode(':', $line, 2));

                // списки через запятую
                if (str_contains($v, ',')) {
                    $meta[$k] = array_values(array_filter(array_map('trim', explode(',', $v))));
                } else {
                    $meta[$k] = trim($v, "\"' ");
                }
            }
        }

        return [$meta, $content];
    }
}
