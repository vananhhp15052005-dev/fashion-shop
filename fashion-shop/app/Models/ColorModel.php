<?php

namespace App\Models;

class ColorModel extends AppModel
{
    protected $table         = 'colors';
    protected $allowedFields = ['name', 'colorCode'];

    protected $validationRules = [
        'id'        => 'permit_empty|is_natural_no_zero',
        'name'      => 'required|max_length[255]|is_unique[colors.name,id,{id}]',
        'colorCode' => 'required|regex_match[/^#[0-9A-Fa-f]{6}$/]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Vui lòng nhập tên màu',
            'max_length' => 'Tên màu tối đa 255 ký tự',
            'is_unique'  => 'Tên màu này đã tồn tại',
        ],
        'colorCode' => [
            'required'    => 'Vui lòng chọn mã màu',
            'regex_match' => 'Mã màu phải có dạng #RRGGBB, ví dụ #FF0000',
        ],
    ];

    // Danh sách có tìm kiếm, phân trang và số biến thể đang dùng màu
    public function listWithUsage(string $keyword = '', int $perPage = 10): array
    {
        $this->select(
            'colors.*, (SELECT COUNT(*) FROM product_variants v WHERE v.colorId = colors.id) AS variantCount',
            false
        );

        if ($keyword !== '') {
            $this->groupStart()
                ->like('colors.name', $keyword)
                ->orLike('colors.colorCode', $keyword)
                ->groupEnd();
        }

        return $this->orderBy('colors.id', 'ASC')->paginate($perPage);
    }

    public function countVariants(int $id): int
    {
        return $this->db->table('product_variants')->where('colorId', $id)->countAllResults();
    }
}