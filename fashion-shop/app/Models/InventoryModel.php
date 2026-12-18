<?php

namespace App\Models;

class InventoryModel extends AppModel
{
    protected $table = 'inventories';
    protected $allowedFields = ['variantId', 'quantity'];

    // Cộng kho (khi nhập hàng). Nếu chưa có dòng tồn kho thì tạo mới.
    public function increase(int $variantId, int $qty): void
    {
        $row = $this->where('variantId', $variantId)->first();
        if ($row === null) {
            $this->insert(['variantId' => $variantId, 'quantity' => $qty]);
            return;
        }
        $this->builder()
            ->set('quantity', 'quantity + ' . $qty, false)
            ->where('variantId', $variantId)
            ->update();
    }

    // Trừ kho (khi bán). Trả về false nếu không đủ hàng.
    public function decrease(int $variantId, int $qty): bool
    {
        $this->builder()
            ->set('quantity', 'quantity - ' . $qty, false)
            ->where('variantId', $variantId)
            ->where('quantity >=', $qty)
            ->update();

        return $this->db->affectedRows() > 0;
    }
}