<?php

declare(strict_types=1);

/**
 * Khởi tạo ứng dụng: autoload, config, session, database, view, route.
 * Được require từ public/index.php (front controller).
 */

use App\Core\Database;
use App\Core\Session;
use App\Core\View;

define('BASE_PATH', dirname(__DIR__));

// Autoload PSR-4 đơn giản: App\ => app/
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = BASE_PATH . '/app/' . $relative . '.php';

    if (is_file($file)) {
        require $file;
    }
});

require BASE_PATH . '/app/helpers.php';

$config = require BASE_PATH . '/config/config.php';

date_default_timezone_set($config['app']['timezone']);

// Hiển thị lỗi theo cấu hình.
if ($config['app']['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}

Database::configure($config['db']);
View::setPath(BASE_PATH . '/views');

Session::start($config['session']['name']);
