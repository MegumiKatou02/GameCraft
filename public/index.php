<?php

declare(strict_types=1);

/**
 * Front controller — mọi request đi qua đây.
 * Document root của container là public/.
 */

use App\Core\Auth;
use App\Core\ErrorPage;
use App\Core\Router;
use App\Core\View;

require dirname(__DIR__) . '/app/Core/ErrorPage.php';

// Đăng ký sớm (trước cả bootstrap) để lỗi FATAL trong lúc khởi tạo — sai cấu
// hình, hết bộ nhớ... — vẫn có trang 500 thay vì trang trắng.
ErrorPage::registerFatalHandler();

// Đệm toàn bộ output của request để shutdown handler có thể xóa nội dung dở
// dang khi gặp lỗi FATAL — người dùng nhận trọn trang 500 sạch. Buffer tự
// được xả khi script kết thúc (kể cả qua Response::html → exit).
ob_start();

try {
    require dirname(__DIR__) . '/app/bootstrap.php';

    $config = require BASE_PATH . '/config/config.php';

    View::share('appName', $config['app']['name']);
    View::share('authUser', Auth::user());
    View::share('currentPath', parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

    $router = new Router();

    require BASE_PATH . '/routes/web.php';

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $path   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    if (!$router->dispatch($method, $path)) {
        ErrorPage::send(404);
    }
} catch (\Throwable $e) {
    // Trang 500 luôn là trang của ứng dụng; khi APP_DEBUG bật, chi tiết lỗi
    // (message + stack trace) nằm trong khối thu gọn của trang đó.
    ErrorPage::send(500, ['exception' => $e]);
}
