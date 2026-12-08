<?php

declare(strict_types=1);

namespace App\Core;

use App\Repositories\UserRepository;

/**
 * Xác thực quản trị dựa trên session. Chỉ tài khoản QUAN_TRI_VIEN còn
 * trạng thái HOAT_DONG mới được vào khu /admin.
 */
final class Auth
{
    private const KEY = 'auth_user';

    public static function attempt(string $username, string $password): bool
    {
        $user = (new UserRepository())->findByUsername($username);

        if ($user === null) {
            return false;
        }

        if ($user['vai_tro'] !== 'QUAN_TRI_VIEN' || $user['trang_thai'] !== 'HOAT_DONG') {
            return false;
        }

        if (!password_verify($password, $user['mat_khau_hash'])) {
            return false;
        }

        Session::regenerate();
        Session::put(self::KEY, [
            'ma_tk'         => (int) $user['ma_tk'],
            'ten_dang_nhap' => $user['ten_dang_nhap'],
            'ho_ten'         => $user['ho_ten'],
        ]);

        return true;
    }

    public static function user(): ?array
    {
        return Session::get(self::KEY);
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        return self::user()['ma_tk'] ?? null;
    }

    public static function logout(): void
    {
        Session::forget(self::KEY);
        Session::regenerate();
    }

    /**
     * Middleware: chặn người chưa đăng nhập.
     * (Response::redirect thoát tiến trình nên nhánh false không chạy tới.)
     */
    public static function requireAdmin(): bool
    {
        if (self::check()) {
            return true;
        }

        Session::flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        Response::redirect('/admin/login');

        return false;
    }
}
