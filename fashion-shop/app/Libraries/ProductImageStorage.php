<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class ProductImageStorage
{
    private const DIR = 'uploads/products';

    /** Trả về thông báo lỗi, hoặc null nếu file hợp lệ */
    public function check(?UploadedFile $file): ?string
    {
        if ($file === null || ! $file->isValid()) {
            return 'Vui lòng chọn ảnh hợp lệ.';
        }
        if (! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp', 'image/avif'], true)
            || @getimagesize($file->getTempName()) === false) {
            return $file->getClientName() . ': định dạng thật là ' . $file->getMimeType() . ', chỉ nhận JPG, PNG, WEBP, AVIF.';
        }
        if ($file->getSize() > 2 * 1024 * 1024) {
            return $file->getClientName() . ': ảnh tối đa 2MB.';
        }

        return null;
    }

    public function store(UploadedFile $file): string
    {
        // Đuôi file suy ra từ nội dung, không tin tên file người dùng gửi lên
        $name = bin2hex(random_bytes(16)) . '.' . $file->guessExtension();
        $file->move(FCPATH . self::DIR, $name);

        return self::DIR . '/' . $name;
    }

    /** Chỉ xóa file khi không còn sản phẩm/biến thể nào dùng */
    public function deleteIfUnused(string $url): void
    {
        $db = db_connect();
        if (! str_starts_with($url, self::DIR . '/')
            || $db->table('products')->where('image', $url)->countAllResults() > 0
            || $db->table('product_variant_images')->where('url', $url)->countAllResults() > 0) {
            return;
        }
        $path = FCPATH . self::DIR . '/' . basename($url);
        if (is_file($path)) {
            unlink($path);
        }
    }

    public static function src(string $url): string
    {
        return preg_match('#^https?://#', $url) ? $url : base_url($url);
    }
}
