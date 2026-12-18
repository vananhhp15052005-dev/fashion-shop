<?php

namespace App\Models;

class OrderModel extends AppModel
{
    protected $table = 'orders';
    protected $allowedFields = [
        'customerId', 'voucherId', 'totalAmount', 'discountAmount', 'finalAmount',
        'customerName', 'customerPhone', 'customerAddress', 'note', 'status',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'createdAt';
    protected $updatedField  = '';

    protected $validationRules = [
        'customerId'      => 'required|is_not_unique[users.id]',
        'customerName'    => 'required|max_length[100]',
        'customerPhone'   => 'required|max_length[20]',
        'customerAddress' => 'required|max_length[255]',
        'status'          => 'permit_empty|in_list[pending,confirmed,shipping,completed,cancelled]',
    ];

    /**
     * @param array $order  dữ liệu bảng orders
     * @param array $items  mỗi phần tử: variantId, productName, sku, color, size, quantity, price
     * @param string $paymentMethod cod|bank_transfer|e_wallet
     * @return int|false id đơn hàng, false nếu thất bại
     */
    public function createWithItems(array $order, array $items, string $paymentMethod)
    {
        $itemModel      = new OrderItemModel();
        $inventoryModel = new InventoryModel();
        $paymentModel   = new PaymentModel();

        $this->db->transStart();

        $orderId = $this->insert($order, true); // true = trả về id vừa insert
        if (! $orderId) {
            $this->db->transRollback();
            return false;
        }

        foreach ($items as $item) {
            if (! $inventoryModel->decrease($item['variantId'], $item['quantity'])) {
                $this->db->transRollback();   // hết hàng -> hủy toàn bộ
                return false;
            }
            $item['orderId']  = $orderId;
            $item['subtotal'] = $item['price'] * $item['quantity'];
            $itemModel->insert($item);
        }

        $paymentModel->insert([
            'orderId'       => $orderId,
            'paymentMethod' => $paymentMethod,
            'amount'        => $order['finalAmount'],
        ]);

        $this->db->transComplete();

        return $this->db->transStatus() ? $orderId : false;
    }

    // Đơn hàng của một khách
    public function byCustomer(int $customerId): array
    {
        return $this->where('customerId', $customerId)->orderBy('createdAt', 'DESC')->findAll();
    }
}