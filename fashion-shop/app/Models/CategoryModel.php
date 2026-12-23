<?php

namespace App\Models;

class CategoryModel extends AppModel
{
    protected $table         = 'categories';
    protected $allowedFields = ['parentId', 'name', 'description'];

    protected $useTimestamps = true;
    protected $createdField  = 'createdAt';
    protected $updatedField  = '';

    protected $validationRules = [
        'name'     => 'required|min_length[2]|max_length[200]',
        'parentId' => 'permit_empty|is_natural_no_zero|is_not_unique[categories.id]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Vui lòng nhập tên danh mục',
            'min_length' => 'Tên danh mục tối thiểu 2 ký tự',
            'max_length' => 'Tên danh mục tối đa 200 ký tự',
        ],
        'parentId' => [
            'is_not_unique' => 'Danh mục cha không tồn tại',
        ],
    ];

    // Lấy danh mục con (hàm cũ của bạn, giữ nguyên)
    public function children(int $parentId): array
    {
        return $this->where('parentId', $parentId)->findAll();
    }

    // Lấy danh mục gốc (hàm cũ của bạn, giữ nguyên)
    public function roots(): array
    {
        return $this->where('parentId', null)->findAll();
    }

    // Danh sách có tên danh mục cha, số sản phẩm, tìm kiếm và phân trang
    public function listWithParent(string $keyword = '', int $perPage = 10): array
    {
        $this->select(
            'categories.*, p.name AS parentName,
             (SELECT COUNT(*) FROM products pr WHERE pr.categoryId = categories.id) AS productCount',
            false
        )->join('categories p', 'p.id = categories.parentId', 'left');

        if ($keyword !== '') {
            $this->like('categories.name', $keyword);
        }

        return $this->orderBy('categories.id', 'DESC')->paginate($perPage);
    }

    // Toàn bộ id con, cháu, chắt... của một danh mục
    public function descendantIds(int $id): array
    {
        $result = [];
        $queue  = [$id];

        while ($queue) {
            $rows   = $this->builder()->select('id')->whereIn('parentId', $queue)->get()->getResultArray();
            $queue  = array_diff(array_map('intval', array_column($rows, 'id')), $result);
            $result = array_merge($result, $queue);
        }

        return $result;
    }

    // Các danh mục có thể chọn làm cha (loại trừ một số id)
    public function selectableParents(array $excludeIds = []): array
    {
        if ($excludeIds) {
            $this->whereNotIn('id', $excludeIds);
        }
        return $this->orderBy('name', 'ASC')->findAll();
    }

    public function countChildren(int $id): int
    {
        return $this->where('parentId', $id)->countAllResults();
    }

    public function countProducts(int $id): int
    {
        return $this->db->table('products')->where('categoryId', $id)->countAllResults();
    }
}