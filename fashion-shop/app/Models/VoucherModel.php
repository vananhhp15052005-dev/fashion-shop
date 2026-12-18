<?php

namespace App\Models;

class VoucherModel extends AppModel
{
    protected $table = 'vouchers';
    protected $allowedFields = ['code', 'description', 'discountValue', 'minOrderAmount', 'startDate', 'endDate', 'status'];
    protected $validationRules = [
        'code'           => 'required|max_length[20]|is_unique[vouchers.code,id,{id}]',
        'discountValue'  => 'required|decimal|greater_than[0]',
        'minOrderAmount' => 'required|decimal|greater_than_equal_to[0]',
        'startDate'      => 'required|valid_date',
        'endDate'        => 'required|valid_date',
    ];

    // Tìm voucher còn hiệu lực, đủ điều kiện đơn tối thiểu
    public function findValid(string $code, float $orderAmount): ?array
    {
        $now = date('Y-m-d H:i:s');
        return $this->where('code', $code)
            ->where('status', 'active')
            ->where('startDate <=', $now)
            ->where('endDate >=', $now)
            ->where('minOrderAmount <=', $orderAmount)
            ->first();
    }
}