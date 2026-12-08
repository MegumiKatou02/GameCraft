<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/** Bảng tai_khoan. */
final class UserRepository
{
    public function findByUsername(string $username): ?array
    {
        return Database::fetchOne(
            'SELECT ma_tk, ten_dang_nhap, email, mat_khau_hash, ho_ten, vai_tro, trang_thai
               FROM tai_khoan
              WHERE ten_dang_nhap = ?',
            [$username]
        );
    }

    public function find(int $id): ?array
    {
        return Database::fetchOne(
            'SELECT ma_tk, ten_dang_nhap, ho_ten, vai_tro, trang_thai FROM tai_khoan WHERE ma_tk = ?',
            [$id]
        );
    }
}
