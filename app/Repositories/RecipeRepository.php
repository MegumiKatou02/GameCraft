<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

/**
 * Bảng cong_thuc + chi_tiet_cong_thuc.
 *
 * chi_tiet_cong_thuc lưu theo ô: (ma_ct, vi_tri_o 1..9, ma_vp, so_luong).
 * Vì vậy một dòng trong form "Nguyên liệu / Số lượng / Vị trí" (vd: 2, 4, 6)
 * được tách thành nhiều dòng chi tiết — mỗi ô một dòng, mỗi ô mang cùng số lượng.
 */
final class RecipeRepository
{
    private const BASE_SELECT = "
        SELECT ct.ma_ct, ct.ma_vp, ct.so_luong_tao, ct.ghi_chu, ct.ma_tk, ct.ngay_cap_nhat,
               v.ten_vp, v.hinh_anh, v.do_hiem, v.hien_thi, l.ma_loai, l.ten_loai
          FROM cong_thuc ct
          JOIN vat_pham v ON v.ma_vp = ct.ma_vp
          JOIN loai_vat_pham l ON l.ma_loai = v.ma_loai
    ";

    /**
     * @return array{rows: array, total: int, page: int, per_page: int, pages: int}
     */
    public function paginate(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $where  = [];
        $params = [];

        if (!empty($filters['category'])) {
            $where[] = 'v.ma_loai = ?';
            $params[] = (int) $filters['category'];
        }

        if (!empty($filters['rarity']) && isset(ItemRepository::RARITIES[$filters['rarity']])) {
            $where[] = 'v.do_hiem = ?';
            $params[] = $filters['rarity'];
        }

        if (!empty($filters['keyword'])) {
            $where[] = 'v.ten_vp LIKE ?';
            $params[] = '%' . $filters['keyword'] . '%';
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $page    = max(1, $page);
        $perPage = max(1, $perPage);

        $total = (int) Database::scalar(
            "SELECT COUNT(*) FROM cong_thuc ct
               JOIN vat_pham v ON v.ma_vp = ct.ma_vp
               JOIN loai_vat_pham l ON l.ma_loai = v.ma_loai {$whereSql}",
            $params
        );

        // Người dùng có thể tự nhập số trang: kẹp về khoảng hợp lệ.
        $pages  = max(1, (int) ceil($total / $perPage));
        $page   = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $rows = Database::fetchAll(
            self::BASE_SELECT . " {$whereSql}
             ORDER BY ct.ngay_cap_nhat DESC, ct.ma_ct DESC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $rows = array_map([$this, 'hydrate'], $rows);

        // Đếm số dòng nguyên liệu khác nhau cho mỗi công thức (1 query gộp).
        if ($rows !== []) {
            $ids = array_column($rows, 'ma_ct');
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $counts = Database::fetchAll(
                "SELECT ma_ct, COUNT(DISTINCT ma_vp) AS so_nguyen_lieu
                   FROM chi_tiet_cong_thuc
                  WHERE ma_ct IN ({$placeholders})
                  GROUP BY ma_ct",
                $ids
            );
            $map = array_column($counts, 'so_nguyen_lieu', 'ma_ct');

            foreach ($rows as &$row) {
                $row['so_nguyen_lieu'] = (int) ($map[$row['ma_ct']] ?? 0);
            }
        }

        return [
            'rows'     => $rows,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
            'pages'    => $pages,
        ];
    }

    public function findByItem(int $itemId): ?array
    {
        $row = Database::fetchOne(self::BASE_SELECT . ' WHERE ct.ma_vp = ?', [$itemId]);

        return $row ? $this->hydrate($row) : null;
    }

    public function find(int $id): ?array
    {
        $row = Database::fetchOne(self::BASE_SELECT . ' WHERE ct.ma_ct = ?', [$id]);

        return $row ? $this->hydrate($row) : null;
    }

    /**
     * Chi tiết theo từng dòng nguyên liệu đã gộp: trả về
     * [['ma_vp', 'ten_vp', 'hinh_anh', 'so_luong', 'tong_so_luong', 'vi_tri' => [2,4,6]], ...]
     * thứ tự theo ô nhỏ nhất.
     *
     * 'so_luong'      = số lượng trong MỘT ô (dùng cho lưới 3x3),
     * 'tong_so_luong' = tổng số lượng của nguyên liệu trong cả bàn chế tạo
     *                   (dùng cho các bảng "Nguyên liệu cần thiết" và form admin).
     */
    public function ingredients(int $recipeId): array
    {
        $rows = Database::fetchAll(
            'SELECT c.ma_vp, c.vi_tri_o, c.so_luong, v.ten_vp, v.hinh_anh
               FROM chi_tiet_cong_thuc c
               JOIN vat_pham v ON v.ma_vp = c.ma_vp
              WHERE c.ma_ct = ?
              ORDER BY c.vi_tri_o',
            [$recipeId]
        );

        return $this->groupRows($rows);
    }

    /** Lưới 3x3 cho view công thức: index 1..9 => dòng nguyên liệu hoặc null. */
    public function grid(int $recipeId): array
    {
        $rows = Database::fetchAll(
            'SELECT c.ma_vp, c.vi_tri_o, c.so_luong, v.ten_vp, v.hinh_anh
               FROM chi_tiet_cong_thuc c
               JOIN vat_pham v ON v.ma_vp = c.ma_vp
              WHERE c.ma_ct = ?',
            [$recipeId]
        );

        $slots = array_fill(1, 9, null);

        foreach ($rows as $row) {
            $slot = (int) $row['vi_tri_o'];

            if ($slot < 1 || $slot > 9) {
                continue;
            }

            // Mỗi ô giữ số lượng riêng của nó, không dùng số đã gộp của ingredients().
            $slots[$slot] = [
                'ma_vp'    => (int) $row['ma_vp'],
                'ten_vp'   => $row['ten_vp'],
                'hinh_anh' => $row['hinh_anh'],
                'so_luong' => (int) $row['so_luong'],
            ];
        }

        return $slots;
    }

    /**
     * Trạng thái từng ô cho form admin: index 1..9 => ['ma_vp'=>int, 'so_luong'=>int] hoặc null.
     * Mỗi ô giữ số lượng riêng của nó (khác với ingredients() đã gộp theo vật phẩm).
     */
    public function slots(int $recipeId): array
    {
        $rows = Database::fetchAll(
            'SELECT vi_tri_o, ma_vp, so_luong FROM chi_tiet_cong_thuc WHERE ma_ct = ?',
            [$recipeId]
        );

        $slots = array_fill(1, 9, null);

        foreach ($rows as $row) {
            $slot = (int) $row['vi_tri_o'];

            if ($slot >= 1 && $slot <= 9) {
                $slots[$slot] = [
                    'ma_vp'    => (int) $row['ma_vp'],
                    'so_luong' => (int) $row['so_luong'],
                ];
            }
        }

        return $slots;
    }

    /**
     * $data: ['ma_vp'=>int, 'so_luong_tao'=>int, 'ghi_chu'=>string, 'ma_tk'=>?int,
     *         'lines'=>[['ma_vp'=>int,'so_luong'=>int,'vi_tri'=>int[]], ...]]
     *
     * 'so_luong' là số lượng đặt ở MỖI ô của dòng; form admin gửi mỗi ô một dòng
     * riêng, nên mỗi dòng thường chỉ có một vị trí.
     */
    public function create(array $data): int
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            Database::run(
                'INSERT INTO cong_thuc (ma_vp, so_luong_tao, ghi_chu, ma_tk) VALUES (?, ?, ?, ?)',
                [$data['ma_vp'], $data['so_luong_tao'], $data['ghi_chu'] ?: null, $data['ma_tk'] ?? null]
            );
            $recipeId = Database::lastInsertId();
            $this->syncIngredients($recipeId, $data['lines']);
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return $recipeId;
    }

    public function update(int $id, array $data): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            Database::run(
                'UPDATE cong_thuc SET ma_vp = ?, so_luong_tao = ?, ghi_chu = ?, ma_tk = ? WHERE ma_ct = ?',
                [$data['ma_vp'], $data['so_luong_tao'], $data['ghi_chu'] ?: null, $data['ma_tk'] ?? null, $id]
            );
            Database::run('DELETE FROM chi_tiet_cong_thuc WHERE ma_ct = ?', [$id]);
            $this->syncIngredients($id, $data['lines']);
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function delete(int $id): void
    {
        Database::run('DELETE FROM cong_thuc WHERE ma_ct = ?', [$id]);
    }

    public function outputUsed(int $itemId, ?int $exceptRecipeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM cong_thuc WHERE ma_vp = ?';
        $params = [$itemId];

        if ($exceptRecipeId !== null) {
            $sql .= ' AND ma_ct <> ?';
            $params[] = $exceptRecipeId;
        }

        return (int) Database::scalar($sql, $params) > 0;
    }

    private function syncIngredients(int $recipeId, array $lines): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO chi_tiet_cong_thuc (ma_ct, vi_tri_o, ma_vp, so_luong) VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE ma_vp = VALUES(ma_vp), so_luong = VALUES(so_luong)'
        );

        foreach ($lines as $line) {
            $amount = max(1, (int) $line['so_luong']);

            foreach ($line['vi_tri'] as $slot) {
                $stmt->execute([$recipeId, (int) $slot, (int) $line['ma_vp'], $amount]);
            }
        }
    }

    private function groupRows(array $rows): array
    {
        $grouped = [];

        foreach ($rows as $row) {
            $itemId = (int) $row['ma_vp'];
            $amount = (int) $row['so_luong'];

            if (!isset($grouped[$itemId])) {
                $grouped[$itemId] = [
                    'ma_vp'         => $itemId,
                    'ten_vp'        => $row['ten_vp'],
                    'hinh_anh'      => $row['hinh_anh'],
                    'so_luong'      => $amount,
                    'tong_so_luong' => 0,
                    'vi_tri'        => [],
                ];
            }

            $grouped[$itemId]['vi_tri'][] = (int) $row['vi_tri_o'];
            $grouped[$itemId]['so_luong'] = $amount;

            // Mỗi dòng chi tiết ứng với một ô, nên cộng dồn chính là tổng.
            $grouped[$itemId]['tong_so_luong'] += $amount;
        }

        return array_values($grouped);
    }

    private function hydrate(array $row): array
    {
        $row['ma_ct']        = (int) $row['ma_ct'];
        $row['ma_vp']        = (int) $row['ma_vp'];
        $row['ma_loai']      = (int) $row['ma_loai'];
        $row['so_luong_tao'] = (int) $row['so_luong_tao'];
        $row['hien_thi']     = (bool) $row['hien_thi'];
        $row['image_url']    = item_image($row['hinh_anh'] ?? null);

        // Nhãn dùng cho thẻ công thức (cùng quy ước với ItemRepository::hydrate).
        $rarity = (string) ($row['do_hiem'] ?? '');
        $row['rarity_label'] = ItemRepository::RARITIES[$rarity] ?? $rarity;
        $row['rarity_class'] = ItemRepository::RARITY_CLASS[$rarity] ?? 'common';
        $row['category_label'] = CategoryRepository::label((string) ($row['ten_loai'] ?? ''));

        return $row;
    }
}
