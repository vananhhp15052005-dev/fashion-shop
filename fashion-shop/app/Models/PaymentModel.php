<?php

namespace App\Models;

class PaymentModel extends AppModel
{
    protected $table = 'payments';
    protected $allowedFields = ['orderId', 'paymentMethod', 'amount', 'paymentStatus'];
    protected $validationRules = [
        'paymentMethod' => 'required|in_list[cod,bank_transfer,e_wallet]',
        'paymentStatus' => 'permit_empty|in_list[pending,completed,cancelled]',
    ];
}