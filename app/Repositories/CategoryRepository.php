<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Bảng loai_vat_pham.
 *
 * Lưu ý: dữ liệu seed lưu tên loại là slug thô ("nguyenlieu", " vatphamtieuhao")
 * nên tên hiển thị được chuẩn hoá ở tầng ứng dụng qua label().
 */
final class CategoryRepository
{
    /** Nhãn hiển thị cho từng loại (slug => tên tiếng Việt). */
    private const LABELS = [
        'vukhi'           => 'Vũ khí',
        'trangbi'         => 'Trang bị',
        'nguyenlieu'      => 'Nguyên liệu',
        'vatphamtieuhao'  => 'Vật phẩm tiêu hao',
        'congcu'          => 'Công cụ',
        'tienich'         => 'Tiện ích',
    ];

    /**
     * Sprite đại diện cho từng loại (slug => tên tệp trong public/assets/img/items).
     * Loại không có trong bảng sẽ hiển thị không kèm ảnh.
     */
    private const ICONS = [
        'vukhi'           => 'iron_sword.png',
        'trangbi'         => 'iron_chestplate.png',
        'nguyenlieu'      => 'iron_ingot.png',
        'vatphamtieuhao'  => 'potion_of_healing.png',
        'congcu'          => 'iron_pickaxe.png',
        'tienich'         => 'lava_bucket.png',
    ];

    public static function label(string $tenLoai): string
    {
        $key = trim($tenLoai);

        return self::LABELS[$key] ?? mb_convert_case($key, MB_CASE_TITLE, 'UTF-8');
    }

    /** Tên tệp sprite của loại, chuỗi rỗng khi loại chưa được gán ảnh. */
    public static function icon(string $tenLoai): string
    {
        return self::ICONS[trim($tenLoai)] ?? '';
    }

    public static function slug(string $tenLoai): string
    {
        return trim($tenLoai);
    }

    /** @return array<int, array{ma_loai:int, ten_loai:string, label:string, icon_url:string, so_vat_pham:int}> */
    public function all(): array
    {
        $rows = Database::fetchAll(
            'SELECT l.ma_loai, l.ten_loai, COUNT(v.ma_vp) AS so_vat_pham
               FROM loai_vat_pham l
               LEFT JOIN vat_pham v ON v.ma_loai = l.ma_loai
              GROUP BY l.ma_loai, l.ten_loai
              ORDER BY l.ma_loai'
        );

        foreach ($rows as &$row) {
            $row['ma_loai']     = (int) $row['ma_loai'];
            $row['label']       = self::label($row['ten_loai']);
            $row['icon_url']    = self::icon($row['ten_loai']) !== ''
                ? item_image(self::icon($row['ten_loai']))
                : '';
            $row['so_vat_pham'] = (int) $row['so_vat_pham'];
        }

        return $rows;
    }

    public function find(int $id): ?array
    {
        $row = Database::fetchOne(
            'SELECT ma_loai, ten_loai FROM loai_vat_pham WHERE ma_loai = ?',
            [$id]
        );

        if ($row !== null) {
            $row['ma_loai'] = (int) $row['ma_loai'];
            $row['label']   = self::label($row['ten_loai']);
        }

        return $row;
    }

    /**
     * Slug mặc định khi tạo loại mới từ tên hiển thị tiếng Việt
     * ("Vũ khí" -> "vukhi").
     */
    public static function slugify(string $text): string
    {
        $map = [
            'à'=>'a','á'=>'a','ả'=>'a','ã'=>'a','ạ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ẳ'=>'a','ẵ'=>'a','ặ'=>'a',
            'â'=>'a','ầ'=>'a','ấ'=>'a','ẩ'=>'a','ẫ'=>'a','ậ'=>'a',
            'đ'=>'d',
            'è'=>'e','é'=>'e','ẻ'=>'e','ẽ'=>'e','ẹ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ể'=>'e','ễ'=>'e','ệ'=>'e',
            'ì'=>'i','í'=>'i','ỉ'=>'i','ĩ'=>'i','ị'=>'i',
            'ò'=>'o','ó'=>'o','ỏ'=>'o','õ'=>'o','ọ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ổ'=>'o','ỗ'=>'o','ộ'=>'o',
            'ơ'=>'o','ờ'=>'o','ớ'=>'o','ở'=>'o','ỡ'=>'o','ợ'=>'o',
            'ù'=>'u','ú'=>'u','ủ'=>'u','ũ'=>'u','ụ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ử'=>'u','ữ'=>'u','ự'=>'u',
            'ỳ'=>'y','ý'=>'y','ỷ'=>'y','ỹ'=>'y','ỵ'=>'y',
        ];

        $text = mb_strtolower($text, 'UTF-8');
        $text = strtr($text, $map);
        $text = preg_replace('/[^a-z0-9]+/', '', $text) ?? $text;

        return $text;
    }

    public function create(string $name): int
    {
        Database::run('INSERT INTO loai_vat_pham (ten_loai) VALUES (?)', [trim($name)]);

        return Database::lastInsertId();
    }

    public function update(int $id, string $name): void
    {
        Database::run('UPDATE loai_vat_pham SET ten_loai = ? WHERE ma_loai = ?', [trim($name), $id]);
    }

    public function delete(int $id): void
    {
        Database::run('DELETE FROM loai_vat_pham WHERE ma_loai = ?', [$id]);
    }

    public function countItems(int $id): int
    {
        return (int) Database::scalar('SELECT COUNT(*) FROM vat_pham WHERE ma_loai = ?', [$id]);
    }

    public function nameExists(string $name, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM loai_vat_pham WHERE ten_loai = ?';
        $params = [trim($name)];

        if ($exceptId !== null) {
            $sql .= ' AND ma_loai <> ?';
            $params[] = $exceptId;
        }

        return (int) Database::scalar($sql, $params) > 0;
    }
}
