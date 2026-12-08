<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Trang lỗi 404 / 500 dùng chung cho front controller và controller.
 *
 * Trang lỗi cố ý không đọc dữ liệu từ database và không dùng header/nav của
 * trang thường: nếu sự cố nằm ở tầng dữ liệu thì trang 500 vẫn phải hiển thị
 * được. Layout `layouts/error` lo phần khung HTML + Tailwind + font.
 *
 * Ngoài các lỗi bắt được bằng try/catch, lớp này còn đăng ký một shutdown
 * handler để dựng trang 500 cho những lỗi FATAL mà try/catch bỏ sót (hết bộ
 * nhớ, E_PARSE trong file được require, ...).
 */
final class ErrorPage
{
    /** Các loại lỗi PHP mà try/catch không bắt được. */
    private const FATAL_TYPES = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];

    /**
     * Render trang lỗi thành chuỗi HTML.
     *
     * Nếu bản thân view lỗi cũng hỏng (thiếu file, lỗi cú pháp...) thì trả về
     * một trang tối giản không phụ thuộc view, thay vì để người dùng nhận
     * trang trắng.
     */
    /** Số tham chiếu dùng chung cho mọi khung trang lỗi trong một request. */
    private static ?string $reference = null;

    public static function render(int $status, array $data = []): string
    {
        $template = $status === 404 ? 'errors/404' : 'errors/500';

        $data += [
            'title'      => $status === 404 ? 'Không tìm thấy trang' : 'Lỗi hệ thống',
            'reference'  => '',
            'debugDetail' => null,
        ];

        try {
            // View + helper e() chỉ có sau khi bootstrap chạy. Nếu lỗi xảy ra
            // trước đó (config hỏng, autoloader lỗi...) thì dùng trang dự phòng.
            if (!class_exists(View::class, false) || !function_exists('e')) {
                return self::fallback($status);
            }

            return View::render($template, $data, 'layouts/error');
        } catch (\Throwable $e) {
            error_log('Không render được trang lỗi: ' . $e);

            return self::fallback($status);
        }
    }

    /**
     * Gửi trang lỗi (đặt mã trạng thái) rồi kết thúc request.
     *
     * Với trang 500: sinh mã tham chiếu, ghi ngoại lệ kèm mã đó vào error_log,
     * và chỉ hiện chi tiết lỗi khi APP_DEBUG bật.
     */
    public static function send(int $status, array $data = []): void
    {
        /** @var \Throwable|null $exception */
        $exception = $data['exception'] ?? null;
        unset($data['exception']);

        if ($status !== 404) {
            $reference = self::reference();
            $data['reference'] = $reference;

            if ($exception instanceof \Throwable) {
                error_log(sprintf('[ref %s] %s', $reference, (string) $exception));

                if (self::debugEnabled()) {
                    $data['debugDetail'] = (string) $exception;
                }
            }
        }

        $body = self::render($status, $data);

        if (!headers_sent()) {
            http_response_code($status);
            header('Content-Type: text/html; charset=utf-8');
        }

        // Xóa output dở dang (nếu có) để chỉ còn trang lỗi.
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        echo $body;
        exit;
    }

    /**
     * Dựng trang 500 cho lỗi FATAL mà try/catch không bắt được.
     * Gọi đúng một lần, càng sớm càng tốt ở front controller.
     */
    public static function registerFatalHandler(): void
    {
        register_shutdown_function(static function (): void {
            $error = error_get_last();

            if ($error === null || !in_array($error['type'], self::FATAL_TYPES, true)) {
                return;
            }

            // Bỏ mọi output dở dang (kể cả buffer của View::capture) để trang
            // lỗi hiện gọn, không bị lẫn nửa trang cũ.
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            $reference = self::reference();
            error_log(sprintf(
                '[ref %s] Fatal %s: %s in %s:%d',
                $reference,
                self::fatalName($error['type']),
                $error['message'],
                $error['file'],
                $error['line']
            ));

            if (!headers_sent()) {
                http_response_code(500);
                header('Content-Type: text/html; charset=utf-8');
            }

            echo self::render(500, [
                'reference' => $reference,
                'debugDetail' => self::debugEnabled()
                    ? sprintf("%s: %s\n\nin %s:%d", self::fatalName($error['type']), $error['message'], $error['file'], $error['line'])
                    : null,
            ]);
        });
    }

    /** Mã tham chiếu ngắn, in trên trang 500 và trong error_log. */
    private static function reference(): string
    {
        return self::$reference ??= strtoupper(bin2hex(random_bytes(4)));
    }

    /**
     * Đọc cờ APP_DEBUG mà không phụ thuộc helper config() — handler có thể
     * chạy khi bootstrap chưa kịp nạp helpers.
     */
    private static function debugEnabled(): bool
    {
        if (function_exists('config')) {
            try {
                return (bool) config('app.debug', false);
            } catch (\Throwable) {
                // rơi xuống đọc trực tiếp biến môi trường
            }
        }

        return filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOL);
    }

    private static function fatalName(int $type): string
    {
        return match ($type) {
            E_ERROR, E_CORE_ERROR       => 'E_ERROR',
            E_PARSE                     => 'E_PARSE',
            E_COMPILE_ERROR             => 'E_COMPILE_ERROR',
            E_USER_ERROR                => 'E_USER_ERROR',
            default                     => 'FATAL',
        };
    }

    /** Trang dự phòng khi chính view lỗi không render được. */
    private static function fallback(int $status): string
    {
        $title = $status === 404 ? 'Không tìm thấy trang' : 'Đã xảy ra lỗi';

        return '<!doctype html><html lang="vi"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>' . $status . ' — ' . $title . '</title></head>'
            . '<body style="font-family:system-ui,-apple-system,Segoe UI,sans-serif;background:#F8FAFC;color:#0F172A;'
            . 'margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px">'
            . '<main style="max-width:420px;text-align:center;background:#fff;border:1px solid #E2E8F0;'
            . 'border-radius:24px;padding:40px 28px;box-shadow:0 10px 30px rgba(15,23,42,.08)">'
            . '<h1 style="font-size:56px;margin:0 0 8px;color:' . ($status === 404 ? '#15803D' : '#991B1B') . '">' . $status . '</h1>'
            . '<h2 style="font-size:20px;margin:0 0 12px">' . $title . '</h2>'
            . '<p style="color:#475569;font-size:14px;line-height:1.6;margin:0 0 24px">'
            . ($status === 404
                ? 'Đường dẫn bạn truy cập không tồn tại hoặc nội dung đã bị gỡ khỏi hệ thống.'
                : 'Hệ thống gặp sự cố khi xử lý yêu cầu. Vui lòng thử lại sau ít phút.')
            . '</p>'
            . '<a href="/" style="display:inline-block;background:#15803D;color:#fff;text-decoration:none;'
            . 'padding:10px 24px;border-radius:9999px;font-weight:600;font-size:14px">Về trang chủ</a>'
            . '</main></body></html>';
    }
}
