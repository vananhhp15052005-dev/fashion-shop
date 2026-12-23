<?php

namespace App\Models;

class ProductVariantModel extends AppModel
{
    protected $table = 'product_variants';
    protected $allowedFields = ['productId', 'sizeId', 'colorId', 'sku', 'price', 'salePrice', 'status'];
    protected $useTimestamps = true;
    protected $createdField  = 'createdAt';
    protected $updatedField  = '';

    protected $validationRules = [
        'id'        => 'permit_empty|is_natural_no_zero',
        'productId' => 'required|is_not_unique[products.id]',
        'sizeId'    => 'required|is_not_unique[sizes.id]',
        'colorId'   => 'required|is_not_unique[colors.id]',
        'sku'       => 'required|max_length[50]|is_unique[product_variants.sku,id,{id}]',
        'price'     => 'required|decimal|greater_than_equal_to[0]',
        'salePrice' => 'required|decimal|greater_than_equal_to[0]',
    ];

    // Tất cả biến thể của 1 sản phẩm, kèm size, màu, tồn kho
    public function byProduct(int $productId): array
    {
        return $this->select('product_variants.*, s.name AS sizeName, c.name AS colorName,
                              c.colorCode, COALESCE(i.quantity, 0) AS stock')
            ->join('sizes s', 's.id = product_variants.sizeId')
            ->join('colors c', 'c.id = product_variants.colorId')
            ->join('inventories i', 'i.variantId = product_variants.id', 'left')
            ->where('product_variants.productId', $productId)
            ->where('product_variants.status', 'active')
            ->findAll();
    }

    public function findBySku(string $sku): ?array
    {
        return $this->where('sku', $sku)->first();
    }
}