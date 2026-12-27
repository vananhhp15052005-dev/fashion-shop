<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Orders extends BaseConfig
{
    /** Trạng thái => [nhãn, màu badge] */
    public array $statuses = [
        'pending'   => ['Chờ xác nhận', 'warning'],
        'confirmed' => ['Đã xác nhận', 'info'],
        'shipping'  => ['Đang giao', 'primary'],
        'completed' => ['Hoàn thành', 'success'],
        'cancelled' => ['Đã hủy', 'secondary'],
    ];

    /** Được chuyển từ trạng thái nào sang trạng thái nào */
    public array $next = [
        'pending'   => ['confirmed', 'cancelled'],
        'confirmed' => ['shipping', 'cancelled'],
        'shipping'  => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    public array $paymentMethods = [
        'cod'           => 'Thanh toán khi nhận hàng (COD)',
        'bank_transfer' => 'Chuyển khoản ngân hàng',
        'e_wallet'      => 'Ví điện tử',
    ];
}
