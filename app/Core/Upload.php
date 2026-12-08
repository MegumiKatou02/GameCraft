<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Nhận ảnh tải lên từ form (input file / kéo thả) và lưu vào thư mục sprite.
 *
 * Chỉ chấp nhận PNG/JPEG/WEBP thật sự (kiểm tra MIME bằng finfo + đọc được
 * kích thước ảnh), đổi tên tệp an toàn và không bao giờ ghi đè ảnh có sẵn.
 */
final class Upload
{
    /**
     * @param array<string,mixed> $file   Một phần tử của $_FILES
     * @param array<string,string> $mimes mime => phần mở rộng
     * @param string $baseName Gợi ý tên tệp (thường lấy từ tên tệp gốc)
     *
     * @return array{filename:?string, error:?string} filename null khi không có tệp
     */
    public static function image(
        array $file,
        string $dir,
        array $mimes,
        int $maxBytes,
        string $baseName
    ): array {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($error === UPLOAD_ERR_NO_FILE) {
            return ['filename' => null, 'error' => null];
        }

        if (in_array($error, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            return ['filename' => null, 'error' => 'Ảnh vượt quá dung lượng cho phép (' . self::humanSize($maxBytes) . ').'];
        }

        if ($error !== UPLOAD_ERR_OK) {
            return ['filename' => null, 'error' => 'Tải ảnh lên thất bại, vui lòng thử lại.'];
        }

        $tmp  = (string) ($file['tmp_name'] ?? '');
        $size = (int) ($file['size'] ?? 0);

        if ($tmp === '' || !is_uploaded_file($tmp)) {
            return ['filename' => null, 'error' => 'Không nhận được tệp tải lên.'];
        }

        if ($size <= 0) {
            return ['filename' => null, 'error' => 'Tệp ảnh rỗng.'];
        }

        if ($size > $maxBytes) {
            return ['filename' => null, 'error' => 'Ảnh vượt quá dung lượng cho phép (' . self::humanSize($maxBytes) . ').'];
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($tmp) ?: '';

        if (!isset($mimes[$mime])) {
            return ['filename' => null, 'error' => 'Chỉ chấp nhận ảnh PNG, JPG hoặc WEBP.'];
        }

        // Chặn tệp giả mạo đuôi/MIME: phải đọc được kích thước ảnh.
        if (@getimagesize($tmp) === false) {
            return ['filename' => null, 'error' => 'Tệp đã chọn không phải ảnh hợp lệ.'];
        }

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            return ['filename' => null, 'error' => 'Không thể tạo thư mục lưu ảnh.'];
        }

        $extension = $mimes[$mime];
        $filename  = self::uniqueName($dir, $baseName, $extension);

        if (!move_uploaded_file($tmp, rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $filename)) {
            return ['filename' => null, 'error' => 'Không thể lưu ảnh vào thư mục dự án.'];
        }

        @chmod(rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $filename, 0644);

        return ['filename' => $filename, 'error' => null];
    }

    /** Tên tệp an toàn, duy nhất: "diamond-sword.png", "diamond-sword-2.png", … */
    private static function uniqueName(string $dir, string $baseName, string $extension): string
    {
        $base = self::slug($baseName);

        if ($base === '') {
            $base = 'item';
        }

        $base = substr($base, 0, 80);

        $candidate = $base . '.' . $extension;
        $i = 2;

        while (is_file(rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $candidate)) {
            $candidate = $base . '-' . $i . '.' . $extension;
            $i++;
        }

        return $candidate;
    }

    /** Bỏ dấu tiếng Việt, chỉ giữ a-z 0-9 và gạch nối. */
    private static function slug(string $text): string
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
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';

        return trim($text, '-');
    }

    private static function humanSize(int $bytes): string
    {
        return $bytes >= 1024 * 1024
            ? round($bytes / (1024 * 1024)) . 'MB'
            : round($bytes / 1024) . 'KB';
    }
}
