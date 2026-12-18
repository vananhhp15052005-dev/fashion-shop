<?php

namespace App\Models;

class ImportReceiptItemModel extends AppModel
{
    protected $table = 'import_receipt_items';
    protected $allowedFields = ['importReceiptId', 'variantId', 'quantity', 'unitPrice', 'subtotal'];
    protected $validationRules = [
        'importReceiptId' => 'required|is_not_unique[import_receipts.id]',
        'variantId'       => 'required|is_not_unique[product_variants.id]',
        'quantity'        => 'required|is_natural_no_zero',
        'unitPrice'       => 'required|decimal',
        'subtotal'        => 'required|decimal',
    ];
}