<?php

namespace App\Models;

class ProductVariantImageModel extends AppModel
{
    protected $table = 'product_variant_images';
    protected $allowedFields = ['variantId', 'url', 'isPrimary', 'sortOrder'];
    protected array $casts = ['isPrimary' => 'bool'];

    public function byVariant(int $variantId): array
    {
        return $this->where('variantId', $variantId)->orderBy('sortOrder', 'ASC')->findAll();
    }

    // Đặt 1 ảnh làm ảnh chính, bỏ cờ ở các ảnh còn lại
    public function setPrimary(int $variantId, int $imageId): void
    {
        $this->where('variantId', $variantId)->set('isPrimary', 0)->update();
        $this->update($imageId, ['isPrimary' => 1]);
    }

    public function galleryForVariant(int $variantId, string $fallbackImage): array
    {
        $images = $this->where('variantId', $variantId)
            ->orderBy('isPrimary', 'DESC')   // ảnh chính lên đầu
            ->orderBy('sortOrder', 'ASC')
            ->findAll();

        // Chưa có ảnh nào -> dùng ảnh đại diện của sản phẩm
        if (empty($images)) {
            return [['url' => $fallbackImage, 'isPrimary' => true, 'sortOrder' => 0]];
        }

        return $images;
    }
}