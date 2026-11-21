<?php
declare(strict_types=1);

/** Renders PHP templates from app/Views, optionally inside a layout. */
final class View
{
    public static function render(string $template, array $data = [], ?string $layout = 'admin/layout'): void
    {
        $content = self::capture($template, $data);
        if ($layout === null) {
            echo $content;
            return;
        }
        echo self::capture($layout, $data + ['content' => $content]);
    }

    private static function capture(string $template, array $data): string
    {
        $file = APP_DIR . '/Views/' . $template . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("View not found: $template");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string)ob_get_clean();
    }
}
