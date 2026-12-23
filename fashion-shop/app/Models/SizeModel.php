<?php

namespace App\Models;

class SizeModel extends AppModel
{
    protected $table         = 'sizes';
    protected $allowedFields = ['name', 'description'];

    protected $validationRules = [
        'id'          => 'permit_empty|is_natural_no_zero',
        'name'        => 'required|max_length[255]|is_unique[sizes.name,id,{id}]',
        'description' => 'required',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Vui lòng nhập tên size',
            'max_length' => 'Tên size tối đa 255 ký tự',
            'is_unique'  => 'Tên size này đã tồn tại',
        ],
        'description' => [
            'required' => 'Vui lòng nhập mô tả (ví dụ: chiều cao, cân nặng phù hợp)',
        ],
    ];

    // Danh sách có tìm kiếm, phân trang và số biến thể đang dùng size
    public function listWithUsage(string $keyword = '', int $perPage = 10): array
    {
        $this->select(
            'sizes.*, (SELECT COUNT(*) FROM product_variants v WHERE v.sizeId = sizes.id) AS variantCount',
            false
        );

        if ($keyword !== '') {
            $this->groupStart()
                ->like('sizes.name', $keyword)
                ->orLike('sizes.description', $keyword)
                ->groupEnd();
        }

        return $this->orderBy('sizes.id', 'ASC')->paginate($perPage);
    }

    // Số biến thể sản phẩm đang dùng size này
    public function countVariants(int $id): int
    {
        return $this->db->table('product_variants')->where('sizeId', $id)->countAllResults();
    }
}