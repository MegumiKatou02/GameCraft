<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Bảng vat_pham.
 *
 * Mọi query đọc cho người dùng cuối đều lọc hien_thi = 1 và join loai_vat_pham
 * để lấy tên loại hiển thị.
 */
final class ItemRepository
{
    public const RARITIES = [
        'THUONG'       => 'Thường',
        'HIEM'         => 'Hiếm',
        'SU_THI'       => 'Sử thi',
        'HUYEN_THOAI'  => 'Huyền thoại',
    ];

    public const RARITY_CLASS = [
        'THUONG'      => 'common',
        'HIEM'        => 'rare',
        'SU_THI'      => 'epic',
        'HUYEN_THOAI' => 'legendary',
    ];

    /** Cột chuẩn của một dòng vật phẩm (kèm tên loại). */
    private const BASE_COLUMNS = 'v.ma_vp, v.ma_loai, v.ten_vp, v.mo_ta, v.hinh_anh, v.do_hiem,'
        . ' v.hien_thi, v.ngay_cap_nhat, l.ten_loai';

    private const BASE_FROM = ' FROM vat_pham v JOIN loai_vat_pham l ON l.ma_loai = v.ma_loai';

    private const BASE_SELECT = 'SELECT ' . self::BASE_COLUMNS . self::BASE_FROM;

    /** Mới cập nhật trước. */
    private const RECENT_ORDER = 'v.ngay_cap_nhat DESC, v.ma_vp DESC';

    /**
     * Mục "Vật phẩm nổi bật / mới cập nhật" ở trang chủ: mới cập nhật trước,
     * cùng mốc thời gian thì xếp theo độ hiếm (Huyền thoại → Sử thi → Hiếm → Thường).
     * FIELD() trả về 1..4 theo thứ tự RARITIES nên ASC đưa độ hiếm cao lên đầu.
     */
    private const FEATURED_ORDER = "v.ngay_cap_nhat DESC,"
        . " FIELD(v.do_hiem, 'HUYEN_THOAI', 'SU_THI', 'HIEM', 'THUONG') ASC,"
        . " v.ma_vp DESC";

    /**
     * Thứ tự "nổi bật": độ hiếm cao → thấp (Huyền thoại → Sử thi → Hiếm → Thường),
     * cùng độ hiếm thì vật phẩm mới cập nhật đứng trước.
     */
    private const RARITY_FIRST_ORDER = "FIELD(v.do_hiem, 'HUYEN_THOAI', 'SU_THI', 'HIEM', 'THUONG') ASC,"
        . " v.ngay_cap_nhat DESC, v.ma_vp DESC";

    /**
     * Danh sách có lọc + phân trang, dùng chung cho trang public và admin.
     *
     * @param array $filters   category, rarity, keyword, visible; và 'order'
     *                         = 'featured' để sắp theo mới cập nhật → độ hiếm
     *                         (mặc định sắp thuần theo mới cập nhật).
     * @return array{rows: array, total: int, page: int, per_page: int, pages: int}
     */
    public function paginate(array $filters = [], int $page = 1, int $perPage = 12, bool $onlyVisible = true): array
    {
        [$where, $params] = $this->buildFilters($filters, $onlyVisible);

        // Chỉ nhận đúng một giá trị cố định, không ghép chuỗi từ input.
        $order = ($filters['order'] ?? '') === 'featured' ? 'featured' : 'recent';

        $page    = max(1, $page);
        $perPage = max(1, $perPage);

        $total = (int) Database::scalar(
            "SELECT COUNT(*) FROM vat_pham v JOIN loai_vat_pham l ON l.ma_loai = v.ma_loai {$where}",
            $params
        );

        // Người dùng có thể tự nhập số trang: kẹp về khoảng hợp lệ.
        $pages  = max(1, (int) ceil($total / $perPage));
        $page   = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $rows = Database::fetchAll(
            self::BASE_SELECT . " {$where}
             ORDER BY " . ($order === 'featured' ? self::FEATURED_ORDER : self::RECENT_ORDER) . "
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        return [
            'rows'     => array_map([$this, 'hydrate'], $rows),
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
            'pages'    => $pages,
        ];
    }

    /**
     * Mục "Mới cập nhật / vật phẩm nổi bật" ở trang chủ.
     *
     * Trả về hai nhóm nối tiếp: $recentCount vật phẩm mới cập nhật trước, rồi
     * $featuredCount vật phẩm nổi bật (độ hiếm cao trước) đã loại những vật
     * phẩm có ở nhóm đầu — nhờ vậy lưới 10 thẻ là 10 vật phẩm khác nhau.
     */
    public function featured(int $recentCount = 5, int $featuredCount = 5): array
    {
        $recentCount   = max(1, $recentCount);
        $featuredCount = max(1, $featuredCount);

        $recentRows = Database::fetchAll(
            self::BASE_SELECT . ' WHERE v.hien_thi = 1 ORDER BY ' . self::RECENT_ORDER
            . ' LIMIT ' . $recentCount
        );

        $recentIds = array_map(static fn (array $row): int => (int) $row['ma_vp'], $recentRows);

        // Chỉ nối thêm placeholder IN (...), không nối giá trị vào SQL.
        $exclude = $recentIds === []
            ? ''
            : ' AND v.ma_vp NOT IN (' . implode(',', array_fill(0, count($recentIds), '?')) . ')';

        $featuredRows = Database::fetchAll(
            self::BASE_SELECT . ' WHERE v.hien_thi = 1' . $exclude
            . ' ORDER BY ' . self::RARITY_FIRST_ORDER
            . ' LIMIT ' . $featuredCount,
            $recentIds
        );

        return array_map([$this, 'hydrate'], array_merge($recentRows, $featuredRows));
    }

    /**
     * Vật phẩm liên quan, xếp theo thứ tự: quan hệ chế tạo → loại vật phẩm → độ hiếm.
     *
     * Quan hệ chế tạo (cả hai chiều, bất kể loại):
     *   - vật phẩm này làm nguyên liệu trong công thức của chúng, hoặc
     *   - chúng là nguyên liệu trong công thức của vật phẩm này.
     * Phần còn lại là các vật phẩm cùng loại để lấp đầy danh sách.
     *
     * Thứ tự: ưu tiên 1 (có quan hệ chế tạo) → 2 (cùng loại), rồi theo loại
     * tăng dần, rồi độ hiếm cao → thấp (Huyền thoại → Sử thi → Hiếm → Thường),
     * cuối cùng theo tên cho ổn định.
     */
    public function related(int $itemId, int $categoryId, int $limit = 4): array
    {
        $rarityRank = "FIELD(v.do_hiem, 'HUYEN_THOAI', 'SU_THI', 'HIEM', 'THUONG')";

        $sql = 'SELECT ' . self::BASE_COLUMNS . ', r.related_rank'
            . ' FROM ('
            . '   SELECT candidate.ma_vp, MIN(candidate.related_rank) AS related_rank'
            . '     FROM ('
            // 1a: vật phẩm dùng chính nó làm nguyên liệu (được chế tạo từ nó).
            . '       SELECT ct.ma_vp AS ma_vp, 1 AS related_rank'
            . '         FROM cong_thuc ct'
            . '         JOIN chi_tiet_cong_thuc c ON c.ma_ct = ct.ma_ct'
            . '        WHERE c.ma_vp = ?'
            . '       UNION ALL'
            // 1b: nguyên liệu trong công thức của chính nó.
            . '       SELECT c.ma_vp AS ma_vp, 1 AS related_rank'
            . '         FROM chi_tiet_cong_thuc c'
            . '         JOIN cong_thuc ct ON ct.ma_ct = c.ma_ct'
            . '         JOIN cong_thuc own ON own.ma_vp = ?'
            . '        WHERE ct.ma_vp = own.ma_vp'
            . '       UNION ALL'
            // 2: cùng loại (lấp đầy danh sách).
            . '       SELECT v2.ma_vp AS ma_vp, 2 AS related_rank'
            . '         FROM vat_pham v2'
            . '        WHERE v2.ma_loai = ?'
            . '     ) candidate'
            . '    WHERE candidate.ma_vp <> ?'
            . '    GROUP BY candidate.ma_vp'
            . ' ) r'
            . ' JOIN vat_pham v ON v.ma_vp = r.ma_vp'
            . ' JOIN loai_vat_pham l ON l.ma_loai = v.ma_loai'
            . ' WHERE v.hien_thi = 1'
            . ' ORDER BY r.related_rank ASC, v.ma_loai ASC, ' . $rarityRank . ' ASC, v.ten_vp ASC'
            . ' LIMIT ' . (int) $limit;

        $rows = Database::fetchAll($sql, [$itemId, $itemId, $categoryId, $itemId]);

        return array_map([$this, 'hydrate'], $rows);
    }

    public function find(int $id, bool $onlyVisible = true): ?array
    {
        $sql = self::BASE_SELECT . ' WHERE v.ma_vp = ?';
        if ($onlyVisible) {
            $sql .= ' AND v.hien_thi = 1';
        }

        $row = Database::fetchOne($sql, [$id]);

        return $row ? $this->hydrate($row) : null;
    }

    public function allForSelect(): array
    {
        $rows = Database::fetchAll(
            self::BASE_SELECT . ' ORDER BY v.hien_thi DESC, v.ten_vp ASC'
        );

        return array_map([$this, 'hydrate'], $rows);
    }

    public function create(array $data): int
    {
        Database::run(
            'INSERT INTO vat_pham (ma_loai, ten_vp, mo_ta, hinh_anh, do_hiem, hien_thi, ma_tk)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                $data['ma_loai'],
                $data['ten_vp'],
                $data['mo_ta'] ?: null,
                $data['hinh_anh'] ?: null,
                $data['do_hiem'],
                $data['hien_thi'] ? 1 : 0,
                $data['ma_tk'] ?? null,
            ]
        );

        return Database::lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        Database::run(
            'UPDATE vat_pham
                SET ma_loai = ?, ten_vp = ?, mo_ta = ?, hinh_anh = ?, do_hiem = ?, hien_thi = ?, ma_tk = ?
              WHERE ma_vp = ?',
            [
                $data['ma_loai'],
                $data['ten_vp'],
                $data['mo_ta'] ?: null,
                $data['hinh_anh'] ?: null,
                $data['do_hiem'],
                $data['hien_thi'] ? 1 : 0,
                $data['ma_tk'] ?? null,
                $id,
            ]
        );
    }

    /** Các vật phẩm có thể chọn làm nguyên liệu / đầu ra (kèm tên loại).
     *
     * @param bool        $onlyVisible Chỉ lấy vật phẩm đang hiển thị.
     * @param string|null $pinnedImage Giữ thêm sprite đang gán cho vật phẩm đang sửa.
     * @param bool        $withoutRecipe Sản phẩm không xuất hiện nếu đã có công thức chế tạo
     *                                  (trừ $exceptRecipeId — công thức đang sửa chính nó).
     * @param int|null    $exceptRecipeId Bỏ qua công thức này khi lọc $withoutRecipe.
     */
    public function allSimple(
        bool $onlyVisible = false,
        ?string $pinnedImage = null,
        bool $withoutRecipe = false,
        ?int $exceptRecipeId = null
    ): array {
        $sql = "SELECT v.ma_vp, v.ma_loai, v.ten_vp, v.hinh_anh, v.do_hiem, v.hien_thi, l.ten_loai
                  FROM vat_pham v
                  JOIN loai_vat_pham l ON l.ma_loai = v.ma_loai";

        $where  = [];
        $params = [];

        if ($onlyVisible) {
            // Vẫn giữ sprite đang gán cho vật phẩm đang sửa, kể cả khi vật phẩm đã ẩn.
            if ($pinnedImage !== null && $pinnedImage !== '') {
                $where[] = '(v.hien_thi = 1 OR v.hinh_anh = ?)';
                $params[] = $pinnedImage;
            } else {
                $where[] = 'v.hien_thi = 1';
            }
        }

        if ($withoutRecipe) {
            // Vật phẩm đã có công thức không được hiện ra để chọn làm đầu ra mới.
            // LEFT JOIN + IS NULL để không bỏ sót vật phẩm khi công thức đang sửa
            // là của chính nó (cong_thuc có UNIQUE(ma_vp) nên join không nhân dòng).
            $sql .= ' LEFT JOIN cong_thuc ct ON ct.ma_vp = v.ma_vp';
            if ($exceptRecipeId !== null) {
                $where[] = '(ct.ma_ct IS NULL OR ct.ma_ct = ?)';
                $params[] = $exceptRecipeId;
            } else {
                $where[] = 'ct.ma_ct IS NULL';
            }
        }

        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY l.ma_loai, v.ten_vp';

        return array_map([$this, 'hydrate'], Database::fetchAll($sql, $params));
    }

    public function setVisible(int $id, bool $visible): void
    {
        Database::run('UPDATE vat_pham SET hien_thi = ? WHERE ma_vp = ?', [$visible ? 1 : 0, $id]);
    }

    public function delete(int $id): void
    {
        Database::run('DELETE FROM vat_pham WHERE ma_vp = ?', [$id]);
    }

    /** Đếm số lần vật phẩm xuất hiện làm nguyên liệu trong công thức. */
    public function usedInRecipes(int $id): int
    {
        return (int) Database::scalar(
            'SELECT COUNT(*) FROM chi_tiet_cong_thuc WHERE ma_vp = ?',
            [$id]
        );
    }

    public function hasRecipe(int $id): bool
    {
        return (int) Database::scalar('SELECT COUNT(*) FROM cong_thuc WHERE ma_vp = ?', [$id]) > 0;
    }

    public function nameExists(string $name, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM vat_pham WHERE ten_vp = ?';
        $params = [trim($name)];

        if ($exceptId !== null) {
            $sql .= ' AND ma_vp <> ?';
            $params[] = $exceptId;
        }

        return (int) Database::scalar($sql, $params) > 0;
    }

    public function countVisible(): int
    {
        return (int) Database::scalar('SELECT COUNT(*) FROM vat_pham WHERE hien_thi = 1');
    }

    private function buildFilters(array $filters, bool $onlyVisible): array
    {
        $where  = [];
        $params = [];

        if ($onlyVisible) {
            $where[] = 'v.hien_thi = 1';
        }

        if (!empty($filters['category'])) {
            $where[] = 'v.ma_loai = ?';
            $params[] = (int) $filters['category'];
        }

        if (!empty($filters['rarity']) && isset(self::RARITIES[$filters['rarity']])) {
            $where[] = 'v.do_hiem = ?';
            $params[] = $filters['rarity'];
        }

        if (isset($filters['visible']) && $filters['visible'] !== '') {
            $where[] = 'v.hien_thi = ?';
            $params[] = (int) $filters['visible'];
        }

        if (!empty($filters['keyword'])) {
            $where[] = '(v.ten_vp LIKE ? OR v.mo_ta LIKE ?)';
            $like = '%' . $filters['keyword'] . '%';
            $params[] = $like;
            $params[] = $like;
        }

        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }

    /**
     * Bổ sung các trường dẫn xuất dùng trong view.
     * Được dùng cho nhiều câu SELECT khác cột nhau nên chỉ xử lý cột nào có mặt.
     */
    private function hydrate(array $row): array
    {
        $row['ma_vp'] = (int) ($row['ma_vp'] ?? 0);

        if (array_key_exists('ma_loai', $row)) {
            $row['ma_loai'] = (int) $row['ma_loai'];
        }

        if (array_key_exists('hien_thi', $row)) {
            $row['hien_thi'] = (bool) $row['hien_thi'];
        }

        $rarity = $row['do_hiem'] ?? '';
        $row['rarity_label'] = self::RARITIES[$rarity] ?? (string) $rarity;
        $row['rarity_class'] = self::RARITY_CLASS[$rarity] ?? 'common';

        $tenLoai = $row['ten_loai'] ?? '';
        $row['category_label'] = CategoryRepository::label($tenLoai);
        $row['category_slug']  = CategoryRepository::slug($tenLoai);

        $row['image_url'] = item_image($row['hinh_anh'] ?? null);

        return $row;
    }
}
