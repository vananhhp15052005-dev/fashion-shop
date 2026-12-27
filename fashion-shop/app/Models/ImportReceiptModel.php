<?php

namespace App\Models;

class ImportReceiptModel extends AppModel
{
    protected $table = 'import_receipts';
    protected $allowedFields = ['supplierId', 'code', 'totalAmount', 'note', 'status'];
    protected $useTimestamps = true;
    protected $createdField  = 'createdAt';
    protected $updatedField  = '';
    protected $validationRules = [
        'id' => 'permit_empty|is_natural_no_zero',
        'supplierId' => 'required|is_not_unique[suppliers.id]',
        'code'       => 'required|max_length[100]|is_unique[import_receipts.code,id,{id}]',
        'status'     => 'permit_empty|in_list[pending,processing,completed]',
    ];
}