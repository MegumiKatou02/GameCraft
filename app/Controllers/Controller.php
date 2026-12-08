<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ErrorPage;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;

abstract class Controller
{
    protected function render(string $template, array $data = [], string $layout = 'layouts/app', int $status = 200): void
    {
        Response::html(View::render($template, $data, $layout), $status);
    }

    /**
     * Trang 404. Truyền $hint để nói rõ cái gì không tìm thấy (vật phẩm,
     * công thức...); mặc định là thông báo chung.
     */
    protected function notFound(?string $hint = null): void
    {
        ErrorPage::send(404, $hint !== null ? ['hint' => $hint] : []);
    }

    protected function redirect(string $path): void
    {
        Response::redirect($path);
    }

    /** Chặn request POST không có CSRF token hợp lệ. */
    protected function guardCsrf(): void
    {
        if ($this->isPost() && !Session::verifyCsrf($_POST['_token'] ?? null)) {
            Session::flash('error', 'Phiên làm việc đã hết hạn, vui lòng thử lại.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/admin');
        }
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    /** Lưu dữ liệu cũ + lỗi để form hiển thị lại sau khi validate thất bại. */
    protected function withErrors(array $errors, array $old): void
    {
        Session::put('_errors', $errors);
        Session::put('_old', $old);
    }

    protected function input(string $key, mixed $default = ''): mixed
    {
        return trim((string) ($_POST[$key] ?? $default));
    }

    protected function flashSuccess(string $message): void
    {
        Session::flash('success', $message);
    }

    protected function flashError(string $message): void
    {
        Session::flash('error', $message);
    }
}
