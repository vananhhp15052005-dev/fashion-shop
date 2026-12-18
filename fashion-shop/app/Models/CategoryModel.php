<?php

namespace App\Models;

class CategoryModel extends AppModel
{
    protected $table = 'categories';
    protected $allowedFields = ['parentId', 'name', 'description'];
    protected $useTimestamps = true;
    protected $createdField  = 'createdAt';
    protected $updatedField  = '';

    protected $validationRules = [
        'name'     => 'required|max_length[200]',
        'parentId' => 'permit_empty|is_natural_no_zero',
    ];

    // Lấy danh mục con
    public function children(int $parentId): array
    {
        return $this->where('parentId', $parentId)->findAll();
    }

    // Lấy danh mục gốc
    public function roots(): array
    {
        return $this->where('parentId', null)->findAll();
    }
}