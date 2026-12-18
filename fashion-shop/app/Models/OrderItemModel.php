<?php

namespace App\Models;

class OrderItemModel extends AppModel
{
    protected $table = 'order_items';
    protected $allowedFields = ['orderId', 'variantId', 'productName', 'sku', 'color', 'size', 'quantity', 'price', 'subtotal'];
}