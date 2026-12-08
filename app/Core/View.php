<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Render view PHP thuần: view con được nhúng vào layout.
 *
 * Flash message, lỗi validate và dữ liệu cũ của form được "tiêu thụ" đúng
 * một lần khi render — nhờ vậy POST validate lỗi rồi redirect vẫn giữ được
 * trạng thái cho lần GET kế tiếp (request POST không render gì).
 */
final class View
{
    private static string $viewsPath = '';

    private static array $shared = [];

    /** Trạng thái (flash/errors/old input) của lần render hiện tại — helpers đọc từ đây. */
    private static array $currentState = [
        'flashes'   => [],
        'errorsBag' => [],
        'oldInput'  => [],
    ];

    public static function setPath(string $path): void
    {
        self::$viewsPath = rtrim($path, '/\\');
    }

    public static function share(string $key, mixed $value): void
    {
        self::$shared[$key] = $value;
    }

    public static function state(string $key, mixed $default = null): mixed
    {
        return self::$currentState[$key] ?? $default;
    }

    public static function render(string $template, array $data = [], string $layout = 'layouts/app'): string
    {
        // Tiêu thụ trạng thái một lần dùng.
        $state = [
            'flashes'    => Session::pullFlashes(),
            'errorsBag'  => Session::get('_errors', []),
            'oldInput'   => Session::get('_old', []),
        ];
        Session::forget('_errors');
        Session::forget('_old');

        self::$currentState = $state;

        $data = array_merge(self::$shared, $state, $data);
        $content = self::capture($template, $data);

        if ($layout === '') {
            return $content;
        }

        return self::capture($layout, array_merge($data, ['content' => $content]));
    }

    private static function capture(string $template, array $data): string
    {
        $file = self::$viewsPath . '/' . str_replace('.', '/', $template) . '.php';

        if (!is_file($file)) {
            throw new \RuntimeException('Không tìm thấy view: ' . $template);
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $file;

        return (string) ob_get_clean();
    }
}
