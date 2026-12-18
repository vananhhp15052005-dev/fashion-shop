<?php

namespace App\Models;

class ProductModel extends AppModel
{
    protected $table = 'products';
    protected $allowedFields = ['categoryId', 'name', 'description', 'image', 'status'];

    protected $validationRules = [
        'categoryId'  => 'required|is_natural_no_zero|is_not_unique[categories.id]',
        'name'        => 'required|max_length[255]',
        'description' => 'required',
        'image'       => 'required|max_length[255]',
        'status'      => 'permit_empty|in_list[active,inactive]',
    ];

    // Danh sách sản phẩm đang bán kèm tên danh mục + giá thấp nhất
    public function listActive(int $perPage = 12): array
    {
        return $this->select('products.*, categories.name AS categoryName, MIN(v.salePrice) AS minPrice')
            ->join('categories', 'categories.id = products.categoryId')
            ->join('product_variants v', "v.productId = products.id AND v.status = 'active'", 'left')
            ->where('products.status', 'active')
            ->groupBy('products.id')
            ->paginate($perPage);
    }
}