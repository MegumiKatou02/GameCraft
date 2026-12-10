<?php

declare(strict_types=1);

/**
 * Hàm tiện ích dùng trong view. Tên ngắn, không namespace.
 */

if (!function_exists('e')) {
    /** Escape HTML. */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('config')) {
    /**
     * Đọc cấu hình theo khóa dạng chấm: config('upload.max_bytes').
     * File config chỉ được nạp một lần cho mỗi request.
     */
    function config(string $key = '', mixed $default = null): mixed
    {
        static $config = null;

        if ($config === null) {
            // Chạy trong closure riêng: file config có biến $config/$key/$value
            // riêng, không được phép ghi đè biến của hàm này.
            $config = (static function (string $file): mixed {
                return require $file;
            })(BASE_PATH . '/config/config.php');
        }

        if ($key === '') {
            return $config;
        }

        $value = $config;

        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    function url(string $path = '/'): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('old')) {
    /** Giá trị cũ của form sau khi validate lỗi (đọc từ trạng thái render hiện tại). */
    function old(string $key, mixed $default = ''): string
    {
        $old = \App\Core\View::state('oldInput', []);

        return e($old[$key] ?? $default);
    }
}

if (!function_exists('errors')) {
    /** @return array<string,string> */
    function errors(): array
    {
        return \App\Core\View::state('errorsBag', []);
    }
}

if (!function_exists('error_for')) {
    function error_for(string $field): ?string
    {
        return errors()[$field] ?? null;
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(\App\Core\Session::csrfToken()) . '">';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return \App\Core\Session::csrfToken();
    }
}

if (!function_exists('query')) {
    /** Giữ nguyên các tham số lọc hiện có, chỉ thay các key được truyền vào. */
    function query(array $overrides = []): string
    {
        $params = array_merge($_GET, $overrides);
        $params = array_filter($params, static fn ($v) => $v !== '' && $v !== null);

        return $params ? '?' . http_build_query($params) : '';
    }
}

if (!function_exists('item_image')) {
    /**
     * Đường dẫn sprite vật phẩm, tự lùi về ảnh nền khi tệp không có trong
     * public/assets/img/items (seed có vài tên ảnh không khớp thư viện).
     */
    function item_image(?string $filename): string
    {
        $fallback = '/assets/img/items/crafting_table.png';
        $filename = trim((string) $filename);

        if ($filename === '' || str_contains($filename, '/') || str_contains($filename, '\\')) {
            return $fallback;
        }

        $file = BASE_PATH . '/public/assets/img/items/' . $filename;

        return is_file($file) ? '/assets/img/items/' . $filename : $fallback;
    }
}

if (!function_exists('vn_date')) {
    function vn_date(?string $datetime, bool $withTime = true): string
    {
        if (!$datetime) {
            return '—';
        }

        $ts = strtotime($datetime);

        return $ts ? date($withTime ? 'd/m/Y H:i' : 'd/m/Y', $ts) : '—';
    }
}

if (!function_exists('active_class')) {
    function active_class(bool $condition, string $classes): string
    {
        return $condition ? $classes : '';
    }
}

if (!function_exists('pagination_links')) {
    /**
     * Sinh dải số trang: 1 … trang hiện tại ±2 … cuối.
     *
     * @return array<int, int|string>
     */
    function pagination_links(int $page, int $pages): array
    {
        if ($pages <= 7) {
            return range(1, $pages);
        }

        $links = [1];
        $start = max(2, $page - 1);
        $end   = min($pages - 1, $page + 1);

        if ($start > 2) {
            $links[] = '…';
        }

        for ($i = $start; $i <= $end; $i++) {
            $links[] = $i;
        }

        if ($end < $pages - 1) {
            $links[] = '…';
        }

        $links[] = $pages;

        return $links;
    }
}
